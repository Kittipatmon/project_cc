<?php

namespace App\Support;

use App\Models\CcRole;
use App\Models\CcRoleAssignment;
use App\Models\EstockItem;
use App\Models\EstockRequest;
use App\Models\EstockRequestItem;
use App\Models\MediaRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EstockNotificationService
{
    /**
     * Build role- and employee-scoped notifications for the currently logged-in employee.
     * Returns empty array when not logged in so internal alerts are never exposed to guests.
     */
    public static function forCurrentEmployee(?array $resolvedRole = null): array
    {
        $authEmp = session('auth_employee');
        if (empty($authEmp)) {
            return [];
        }

        if ($resolvedRole === null) {
            $resolvedRole = self::resolveRole($authEmp);
        }

        $roleSlug = (string) ($resolvedRole['slug'] ?? $resolvedRole['roleSlug'] ?? 'staff');
        $perms = $resolvedRole['permissions'] ?? [];
        $isSuperAdmin = in_array($roleSlug, ['super_admin', 'system_admin'], true);
        $canManageStock = $isSuperAdmin || in_array('manage_stock', $perms, true);
        $canViewAllReqs = $isSuperAdmin || in_array('view_all_requests', $perms, true);
        $canSignStep2 = $isSuperAdmin || in_array('sign_step2', $perms, true);
        $canSignStep3 = $isSuperAdmin || in_array('sign_step3', $perms, true);
        $canSignStep4 = $isSuperAdmin || in_array('sign_step4', $perms, true);
        $canSignReturn = $isSuperAdmin || in_array('sign_return', $perms, true);

        $empId = isset($authEmp['id']) ? (int) $authEmp['id'] : 0;
        $fullName = trim((string) ($authEmp['full_name'] ?? ''));
        $deptName = trim((string) ($authEmp['dept_name'] ?? ''));

        $managedDeptNames = [];
        if ($empId > 0) {
            try {
                $managedDeptNames = DB::connection('userkmlnew')
                    ->table('departments')
                    ->where('manager_id', $empId)
                    ->pluck('name')
                    ->map(fn ($n) => trim((string) $n))
                    ->filter()
                    ->values()
                    ->all();
            } catch (\Throwable $e) {
                $managedDeptNames = [];
            }
        }

        $alerts = [];
        try {
            $today = now()->startOfDay();

            // 1. eStock Pending approval requests scoped to approver / requester / CC role
            $pendingReqs = EstockRequest::where('approval_step', '<', 4)->orderByDesc('id')->get();
            foreach ($pendingReqs as $req) {
                $reqDept = trim((string) $req->department);
                $isOwnRequest = $fullName !== '' && trim((string) $req->requester_name) === $fullName;
                $isOwnDept = ($deptName !== '' && $reqDept === $deptName)
                    || in_array($reqDept, $managedDeptNames, true);

                $step = (int) ($req->approval_step ?? 1);
                $canApproveThis = $isSuperAdmin
                    || ($step === 1 && $canSignStep2 && $isOwnDept)
                    || ($step === 2 && $canSignStep3)
                    || ($step === 3 && $canSignStep4);

                $isRelevant = $canApproveThis || $isOwnRequest || $canViewAllReqs;
                if (!$isRelevant) {
                    continue;
                }

                $nextRole = match ($step) {
                    1 => 'รอหัวหน้าฝ่ายอนุมัติ (ขั้นที่ 2)',
                    2 => 'รอ Admin ฝ่าย CC จัดเตรียมของ (ขั้นที่ 3)',
                    3 => 'รอผู้จัดการฝ่าย CC อนุมัติตัดสต็อก (ขั้นที่ 4)',
                    default => 'รอดำเนินการ',
                };
                $isRetro = (bool) $req->is_retroactive;
                $targetUrl = ($canApproveThis && !$isOwnRequest)
                    ? url('/estock?view=requests&tab=approvals')
                    : url('/estock?view=requests');

                $alerts[] = [
                    'id' => "req-{$req->id}-step-{$step}",
                    'category' => 'approval',
                    'severity' => $isRetro ? 'danger' : 'info',
                    'title' => ($isRetro ? '[เบิกย้อนหลัง • อนุมัติพิเศษ] ' : 'คำขอเบิก eStock ') . "{$req->code} จาก{$req->department}",
                    'message' => "ผู้ขอ: {$req->requester_name} • {$nextRole}",
                    'time' => $req->requested_at ? $req->requested_at->format('Y-m-d H:i') : '',
                    'actionType' => ($canApproveThis && !$isOwnRequest) ? 'open_approval' : 'open_request',
                    'targetId' => $req->id,
                    'url' => $targetUrl,
                ];
            }

            // 1b. CC Media pending approval / active status alerts
            $activeMediaReqs = MediaRequest::whereNotIn('status', ['เสร็จสิ้น', 'ยกเลิก'])
                ->orderByDesc('id')
                ->get();
            foreach ($activeMediaReqs as $m) {
                $mDept = trim((string) $m->department_name);
                $isOwnRequest = ($empId > 0 && $m->requester_id && (int) $m->requester_id === $empId)
                    || ($fullName !== '' && trim((string) $m->requester_name) === $fullName);
                $isOwnDept = ($deptName !== '' && $mDept === $deptName)
                    || in_array($mDept, $managedDeptNames, true);
                $isNamedHead = $fullName !== '' && trim((string) $m->head_approver_name) === $fullName;

                $step = (int) ($m->approval_step ?? 1);
                $canApproveThis = false;
                if ($step < 3) {
                    if ($isSuperAdmin) {
                        $canApproveThis = true;
                    } elseif ($step === 1) {
                        $canApproveThis = $isNamedHead || ($canSignStep2 && $isOwnDept);
                    } elseif ($step === 2) {
                        $canApproveThis = in_array($roleSlug, ['cc_manager', 'manager_cc'], true) || $canSignStep4;
                    }
                }

                $shouldNotifyOwn = $isOwnRequest && in_array((string) $m->status, ['ข้อมูลไม่ครบ', 'กำลังดำเนินการ', 'รอตรวจรับ'], true);
                if (!$canApproveThis && !$shouldNotifyOwn) {
                    continue;
                }

                $codeLabel = trim((string) ($m->code ?: ('MEDIA-' . $m->id)));
                $stepLabel = match ($step) {
                    1 => 'รอหัวหน้าฝ่ายอนุมัติ',
                    2 => 'รอผู้จัดการฝ่าย CC อนุมัติ',
                    default => (string) ($m->status ?: 'กำลังดำเนินการ'),
                };

                $alerts[] = [
                    'id' => "media-{$m->id}-step-{$step}",
                    'category' => 'approval',
                    'severity' => $m->status === 'ข้อมูลไม่ครบ' ? 'warning' : 'info',
                    'title' => "คำขอจัดทำสื่อ {$codeLabel}: " . ($m->title ?: $m->media_type ?: 'งานสื่อประชาสัมพันธ์'),
                    'message' => "ผู้ขอ: {$m->requester_name} ({$m->department_name}) • {$stepLabel}",
                    'time' => $m->created_at ? $m->created_at->format('Y-m-d H:i') : '',
                    'actionType' => 'open_url',
                    'targetId' => $m->id,
                    'url' => $canApproveThis
                        ? url('/media?view=requests&tab=approvals')
                        : url('/media?view=requests'),
                ];
            }

            // 2. Low stock & Expiring/Expired alerts — ONLY for employees with manage_stock permission (CC / Admin)
            if ($canManageStock) {
                foreach (EstockItem::all() as $item) {
                    if ($item->is_expired) {
                        $alerts[] = [
                            'id' => "exp-{$item->id}",
                            'category' => 'stock',
                            'severity' => 'danger',
                            'title' => "วัสดุหมดอายุ: {$item->name}",
                            'message' => "รหัส {$item->code} หมดอายุแล้ว ({$item->expiry_date}) ระบบงดการเบิกจ่ายอัตโนมัติ",
                            'time' => $item->expiry_date,
                            'actionType' => 'filter_expired',
                            'targetId' => $item->id,
                            'url' => url('/estock?view=stock'),
                        ];
                    } elseif (!empty($item->expiry_date)) {
                        $daysLeft = (int) $today->diffInDays(Carbon::parse($item->expiry_date)->startOfDay(), false);
                        if ($daysLeft >= 0 && $daysLeft <= 60) {
                            $alerts[] = [
                                'id' => "exp-soon-{$item->id}",
                                'category' => 'stock',
                                'severity' => 'warning',
                                'title' => "ใกล้หมดอายุใน {$daysLeft} วัน: {$item->name}",
                                'message' => "รหัส {$item->code} จะหมดอายุวันที่ {$item->expiry_date} (เตือนล่วงหน้า 30–60 วัน)",
                                'time' => $item->expiry_date,
                                'actionType' => 'filter_expiring',
                                'targetId' => $item->id,
                                'url' => url('/estock?view=stock'),
                            ];
                        }
                    }

                    if (!$item->is_expired && $item->stock <= 5) {
                        $alerts[] = [
                            'id' => "low-{$item->id}-qty-{$item->stock}",
                            'category' => 'stock',
                            'severity' => $item->stock === 0 ? 'danger' : 'warning',
                            'title' => "{$item->name} เหลือ {$item->stock} {$item->unit}",
                            'message' => "สต็อกใกล้หมด (รหัส {$item->code}) กรุณาวางแผนจัดซื้อ/ผลิตเพิ่มล่วงหน้า 30–60 วัน",
                            'time' => 'เรียลไทม์',
                            'actionType' => 'filter_low_stock',
                            'targetId' => $item->id,
                            'url' => url('/estock?view=stock'),
                        ];
                    }
                }
            }

            // 3. Upcoming booth equipment returns scoped to CC/Admin or own requester/department
            $unreturnedBoothItems = EstockRequestItem::with('request')
                ->whereNotNull('return_date')
                ->where(fn ($q) => $q->whereNull('return_status')->orWhere('return_status', '!=', 'คืนแล้ว'))
                ->whereHas('request', fn ($q) => $q->where('approval_step', '>=', 4))
                ->get();

            foreach ($unreturnedBoothItems as $ri) {
                $req = $ri->request;
                if (!$req) continue;

                $reqDept = trim((string) $req->department);
                $isOwnRequest = $fullName !== '' && trim((string) $req->requester_name) === $fullName;
                $isOwnDept = ($deptName !== '' && $reqDept === $deptName)
                    || in_array($reqDept, $managedDeptNames, true);
                $isRelevant = $canSignReturn || $canManageStock || $isOwnRequest || $isOwnDept;
                if (!$isRelevant) continue;

                $daysToReturn = (int) $today->diffInDays(Carbon::parse($ri->return_date)->startOfDay(), false);
                if ($daysToReturn <= 3) {
                    $alerts[] = [
                        'id' => "ret-item-{$ri->id}",
                        'category' => 'return',
                        'severity' => $daysToReturn < 0 ? 'danger' : 'warning',
                        'title' => $daysToReturn < 0
                            ? "เกินกำหนดคืนอุปกรณ์: {$ri->item_name} ({$req->code})"
                            : "ใกล้ครบกำหนดคืนใน {$daysToReturn} วัน: {$ri->item_name}",
                        'message' => "{$req->department} • จำนวน {$ri->qty} {$ri->unit} • กำหนดคืน {$ri->return_date}",
                        'time' => $ri->return_date,
                        'actionType' => 'open_request',
                        'targetId' => $req->id,
                        'url' => url('/estock?view=requests'),
                    ];
                }
            }
        } catch (\Throwable $e) {
            return [];
        }

        return $alerts;
    }

    public static function resolveRole(array $authEmp): array
    {
        $empCode = (string) ($authEmp['emp_code'] ?? '');
        $deptId = isset($authEmp['dept_id']) ? (string) $authEmp['dept_id'] : '';
        $empId = isset($authEmp['id']) ? (int) $authEmp['id'] : 0;

        $empAssign = $empCode !== ''
            ? CcRoleAssignment::with('role')->where('target_type', 'employee')->where('target_key', $empCode)->first()
            : null;
        if ($empAssign && $empAssign->role) {
            return [
                'slug' => (string) ($empAssign->role->slug ?? 'staff'),
                'permissions' => $empAssign->role->permissions ?? [],
            ];
        }

        $deptAssign = $deptId !== ''
            ? CcRoleAssignment::with('role')->where('target_type', 'department')->where('target_key', $deptId)->first()
            : null;
        if ($deptAssign && $deptAssign->role) {
            return [
                'slug' => (string) ($deptAssign->role->slug ?? 'staff'),
                'permissions' => $deptAssign->role->permissions ?? [],
            ];
        }

        try {
            if ($empId > 0) {
                $isDeptManager = DB::connection('userkmlnew')
                    ->table('departments')
                    ->where('manager_id', $empId)
                    ->exists();
                if ($isDeptManager) {
                    $headRole = CcRole::where('slug', 'dept_head')->first();
                    return [
                        'slug' => 'dept_head',
                        'permissions' => $headRole->permissions ?? ['export_report', 'sign_step2'],
                    ];
                }
            }
        } catch (\Throwable $e) {
            // fallback
        }

        return ['slug' => 'staff', 'permissions' => []];
    }
}

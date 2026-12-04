<?php

namespace App\Http\Controllers;

use App\Models\EstockRequest;
use App\Models\MediaRequest;
use App\Support\EstockNotificationService;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $auth = session('auth_employee');
        $resolvedRole = !empty($auth) ? EstockNotificationService::resolveRole($auth) : ['slug' => 'staff', 'permissions' => []];

        $notifications = EstockNotificationService::forCurrentEmployee($resolvedRole);
        $canAccessManagement = $this->canCurrentUserAccessManagement($resolvedRole);
        $homeRequestCounts = $this->buildCurrentUserRequestCounts($resolvedRole);

        return view('index', [
            'homeNotifications'   => $notifications,
            'canAccessManagement' => $canAccessManagement,
            'homeRequestCounts'   => $homeRequestCounts,
        ]);
    }

    private function buildCurrentUserRequestCounts(array $resolvedRole): array
    {
        $auth = session('auth_employee');
        if (!$auth) {
            return ['estock' => 0, 'media' => 0, 'total' => 0];
        }

        $myId = isset($auth['id']) ? (int) $auth['id'] : 0;
        $myName = trim((string) ($auth['full_name'] ?? ''));
        $myDept = trim((string) ($auth['dept_name'] ?? ''));

        $roleSlug = (string) ($resolvedRole['slug'] ?? 'staff');
        $perms = is_array($resolvedRole['permissions'] ?? null) ? $resolvedRole['permissions'] : [];
        $isSuperAdmin = in_array($roleSlug, ['super_admin', 'system_admin'], true);
        $canSignStep2 = $isSuperAdmin || in_array('sign_step2', $perms, true);
        $canSignStep3 = $isSuperAdmin || in_array('sign_step3', $perms, true);
        $canSignStep4 = $isSuperAdmin || in_array('sign_step4', $perms, true);

        $managedDeptNames = [];
        if ($myId > 0) {
            try {
                $managedDeptNames = DB::connection('userkmlnew')
                    ->table('departments')
                    ->where('manager_id', $myId)
                    ->pluck('name')
                    ->map(fn ($n) => trim((string) $n))
                    ->filter()
                    ->values()
                    ->all();
            } catch (\Throwable $e) {
                $managedDeptNames = [];
            }
        }

        $estockCount = 0;
        $mediaCount = 0;

        try {
            // 1. eStock: unique active requests that are either user's own OR awaiting user's approval
            $activeEstock = EstockRequest::where('approval_step', '<', 4)->get();
            foreach ($activeEstock as $req) {
                $reqDept = trim((string) $req->department);
                $isMine = $myName !== '' && trim((string) $req->requester_name) === $myName;
                $isOwnDept = ($myDept !== '' && $reqDept === $myDept)
                    || in_array($reqDept, $managedDeptNames, true);
                $step = (int) ($req->approval_step ?? 1);

                $canApprove = $isSuperAdmin
                    || ($step === 1 && $canSignStep2 && $isOwnDept)
                    || ($step === 2 && $canSignStep3)
                    || ($step === 3 && $canSignStep4);

                if ($isMine || $canApprove) {
                    $estockCount++;
                }
            }

            // 2. CC Media: unique active requests that are either user's own OR awaiting user's approval
            $activeMedia = MediaRequest::whereNotIn('status', ['เสร็จสิ้น', 'ยกเลิก'])->get();
            foreach ($activeMedia as $r) {
                $rDept = trim((string) $r->department_name);
                $isMine = ($myId > 0 && $r->requester_id && (int) $r->requester_id === $myId)
                    || ($myName !== '' && trim((string) $r->requester_name) === $myName);
                $isOwnDept = ($myDept !== '' && $rDept === $myDept)
                    || in_array($rDept, $managedDeptNames, true);

                $step = (int) ($r->approval_step ?? 1);
                $canApprove = false;
                if ($step < 3) {
                    if ($isSuperAdmin) {
                        $canApprove = true;
                    } elseif ($step === 1) {
                        $canApprove = ($myName !== '' && trim((string) $r->head_approver_name) === $myName)
                            || ($canSignStep2 && $isOwnDept);
                    } elseif ($step === 2) {
                        $canApprove = in_array($roleSlug, ['cc_manager', 'manager_cc'], true) || $canSignStep4;
                    }
                }

                if ($isMine || $canApprove) {
                    $mediaCount++;
                }
            }
        } catch (\Throwable $e) {
            return ['estock' => 0, 'media' => 0, 'total' => 0];
        }

        return [
            'estock' => $estockCount,
            'media'  => $mediaCount,
            'total'  => $estockCount + $mediaCount,
        ];
    }

    private function canCurrentUserAccessManagement(array $resolvedRole): bool
    {
        $auth = session('auth_employee');
        if (!$auth) {
            return false;
        }

        $roleSlug = (string) ($resolvedRole['slug'] ?? 'staff');
        if (in_array($roleSlug, ['super_admin', 'system_admin'], true)) {
            return true;
        }

        $perms = is_array($resolvedRole['permissions'] ?? null) ? $resolvedRole['permissions'] : [];
        $mgmtPerms = [
            'view_all_requests',
            'sign_step2',
            'sign_step3',
            'sign_step4',
            'sign_return',
            'approve_head',
            'approve_admin_cc',
            'approve_manager_cc',
            'manage_stock',
            'view_budget',
            'export_report',
            'manage_permissions',
        ];

        return count(array_intersect($perms, $mgmtPerms)) > 0;
    }
}

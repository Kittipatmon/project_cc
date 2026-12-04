<?php

namespace App\Http\Controllers;

use App\Models\CcRole;
use App\Models\CcRoleAssignment;
use App\Models\MediaRequest;
use App\Models\MediaRequestComment;
use App\Models\MediaService;
use App\Services\MediaEmailNotificationService;
use App\Support\EstockNotificationService;
use App\Support\SimpleXlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MediaRequestController extends Controller
{
    public const SLA_RULES = [
        'graphic' => ['label' => 'งานกราฟิก (Graphic Design)', 'days' => 7, 'revision_days' => 3],
        'video'   => ['label' => 'งานวิดีโอ (Video Production)', 'days' => 14, 'revision_days' => 5],
        'photo'   => ['label' => 'งานถ่ายภาพ (Photography)', 'days' => 5, 'revision_days' => 0],
    ];

    public function index()
    {
        return view('media.index');
    }

    /**
     * GET /media/requests/{mediaRequest}/form
     * Read-only Form-style view matching /media?view=form with live MySQL data.
     */
    public function showRequestForm(MediaRequest $mediaRequest)
    {
        if (!session('auth_employee')) {
            return redirect()->route('login');
        }

        $mediaRequest->load('comments');
        return view('media.request_form', [
            'req'      => $mediaRequest,
            'slaRules' => self::SLA_RULES,
        ]);
    }

    /**
     * GET /media/api/state
     * Returns live MySQL state for CC Media Request System (never exposing emp_code).
     */
    public function state(): JsonResponse
    {
        // Auto-cancel stale open requests with > 3 months of inactivity (Memo Item 5)
        $threeMonthsAgo = Carbon::now('Asia/Bangkok')->subMonths(3);
        MediaRequest::whereNotIn('status', ['เสร็จสิ้น', 'ยกเลิก'])
            ->where('last_activity_at', '<', $threeMonthsAgo)
            ->update([
                'status' => 'ยกเลิก',
                'completeness_status' => 'incomplete',
            ]);

        $authSession = session('auth_employee');
        $authSafe = $authSession ? [
            'id'        => $authSession['id'] ?? null,
            'full_name' => $authSession['full_name'] ?? '',
            'dept_id'   => $authSession['dept_id'] ?? null,
            'dept_name' => $authSession['dept_name'] ?? '',
            'role'      => $authSession['role'] ?? 'staff',
        ] : null;

        $rbac = $this->resolveRbac($authSession);

        // Fetch departments & head approvers from appkum_user (read-only)
        $departments = [];
        try {
            $rows = DB::connection('userkmlnew')
                ->table('departments as d')
                ->leftJoin('employees as h', 'h.id', '=', 'd.head_id')
                ->select('d.id', 'd.name', DB::raw("TRIM(CONCAT(COALESCE(h.first_name,''), ' ', COALESCE(h.last_name,''))) as head_name"))
                ->orderBy('d.name')
                ->get();

            foreach ($rows as $row) {
                $departments[] = [
                    'id'       => (int) $row->id,
                    'name'     => (string) $row->name,
                    'headName' => trim((string) ($row->head_name ?? '')) ?: 'หัวหน้าฝ่าย',
                ];
            }
        } catch (\Throwable $e) {
            $departments = [
                ['id' => 1, 'name' => 'Corporate Communication', 'headName' => 'ชญานิศ ติณเวส'],
                ['id' => 2, 'name' => 'Human Assets Management', 'headName' => 'วิวัฒน์นลัก ศิริพรชัย'],
            ];
        }

        // Load requests scoped by logged-in user (Guests NEVER receive any requests)
        $roleSlug = $rbac['roleSlug'] ?? 'guest';
        $canViewAllMedia = $authSafe && in_array($roleSlug, ['super_admin', 'system_admin', 'manager_cc', 'admin_cc'], true);

        if (!$authSafe) {
            $requests = collect();
        } else {
            $query = MediaRequest::with('comments')->orderByDesc('created_at');
            if (!$canViewAllMedia) {
                $myId = $authSafe['id'] ?? null;
                $myName = trim((string) ($authSafe['full_name'] ?? ''));
                $myDept = trim((string) ($authSafe['dept_name'] ?? ''));
                $isDeptHead = ($roleSlug === 'dept_head');
                $query->where(function ($q) use ($myId, $myName, $myDept, $isDeptHead) {
                    if ($myId !== null) {
                        $q->where('requester_id', $myId);
                    }
                    if ($myName !== '') {
                        $q->orWhere('requester_name', $myName)
                          ->orWhere('head_approver_name', $myName);
                    }
                    if ($isDeptHead && $myDept !== '') {
                        $q->orWhere('department_name', $myDept);
                    }
                });
            }
            $requests = $query->get()
                ->map(fn (MediaRequest $r) => $this->formatRequest($r))
                ->values();
        }

        // Unified role/employee-scoped notifications (identical across Homepage, eStock & CC Media)
        $notifications = $authSafe ? EstockNotificationService::forCurrentEmployee() : [];

        // Media service types (managed in Admin → ประเภทสื่อ & SLA)
        $services = MediaService::orderBy('sort_order')->orderBy('id')->get()->map(fn (MediaService $s) => [
            'id'            => $s->id,
            'type'          => $s->media_type,
            'categoryLabel' => $s->category_label,
            'subtype'       => $s->subtype,
            'desc'          => $s->description ?? '',
            'icon'          => $s->icon ?: 'fa-palette',
            'slaDays'       => (int) $s->sla_days,
            'revisionDays'  => (int) $s->revision_days,
            'revisionNote'  => $s->revision_note ?: ($s->revision_days > 0 ? "แก้ไข +{$s->revision_days} วันทำการ" : 'ตามกำหนด SLA'),
            'isActive'      => (bool) $s->is_active,
            'sortOrder'     => (int) $s->sort_order,
        ])->values();

        return response()->json([
            'authUser'      => $authSafe,
            'rbac'          => $rbac,
            'departments'   => $departments,
            'requests'      => $requests,
            'services'      => $services,
            'notifications' => $notifications,
            'slaRules'      => self::SLA_RULES,
            'serverDate'    => Carbon::now('Asia/Bangkok')->toDateString(),
        ]);
    }

    /**
     * POST /media/api/requests
     * Create a new CC Media Request (Step 1: Catalog + Form + Graphic Brief + Duplicate + File Upload + e-Signature).
     */
    public function storeRequest(Request $request): JsonResponse
    {
        $auth = session('auth_employee');
        if (!$auth) {
            return response()->json([
                'ok'      => false,
                'message' => 'กรุณาเข้าสู่ระบบด้วยบัญชีพนักงานก่อนส่งคำขอจัดทำสื่อ',
            ], 401);
        }

        $validated = $request->validate([
            'media_type'           => 'required|in:graphic,video,photo',
            'media_subtype'        => 'required|string|max:80',
            'title'                => 'required|string|max:200',
            'purpose'              => 'nullable|string|max:255',
            'urgency'              => 'nullable|in:ปกติ,เร่งด่วน',
            'channels'             => 'nullable',
            'dimensions'           => 'nullable|string|max:120',
            'headline'             => 'nullable|string|max:255',
            'sub_headline'         => 'nullable|string|max:255',
            'detail'               => 'nullable|string|max:5000',
            'note'                 => 'nullable|string|max:2000',
            'requester_nickname'   => 'nullable|string|max:60',
            'deadline_date'        => 'required|date',
            'is_retroactive'       => 'nullable|boolean',
            'actual_used_date'     => 'nullable|date',
            'retroactive_reason'   => 'nullable|string|max:1000',
            'requester_signature'  => 'required|string',
            'duplicated_from_code' => 'nullable|string|max:32',
            'files.*'              => 'nullable|file|mimes:png,jpg,jpeg,webp,pdf|max:10240',
        ]);

        $type = $validated['media_type'];
        $slaDays = self::SLA_RULES[$type]['days'];
        $isRetroactive = filter_var($request->input('is_retroactive', false), FILTER_VALIDATE_BOOLEAN);
        $now = Carbon::now('Asia/Bangkok');
        $minDeadline = $this->addWorkingDays($now->copy()->startOfDay(), $slaDays);
        $deadline = Carbon::parse($validated['deadline_date'], 'Asia/Bangkok')->startOfDay();

        if ($isRetroactive) {
            if (empty($validated['actual_used_date']) || empty(trim((string) ($validated['retroactive_reason'] ?? '')))) {
                return response()->json([
                    'ok'      => false,
                    'message' => 'โหมดขอย้อนหลังต้องระบุวันที่ใช้งานจริงและเหตุผลประกอบการพิจารณาอนุมัติพิเศษ',
                ], 422);
            }
        } else {
            if ($deadline->lt($minDeadline)) {
                return response()->json([
                    'ok'      => false,
                    'message' => "งานประเภทนี้ต้องส่งคำขอล่วงหน้าอย่างน้อย {$slaDays} วันทำการ (เร็วสุดวันที่ " . $minDeadline->format('d/m/') . ($minDeadline->year + 543) . ')',
                ], 422);
            }
        }

        // Parse channels (can arrive as JSON string in FormData or array)
        $channels = $request->input('channels', []);
        if (is_string($channels)) {
            $decoded = json_decode($channels, true);
            $channels = is_array($decoded) ? $decoded : [];
        }

        // Handle reference file uploads (png/jpg/pdf)
        $uploadedFiles = [];
        if ($request->hasFile('files')) {
            $destDir = public_path('uploads/media');
            if (!is_dir($destDir)) {
                @mkdir($destDir, 0775, true);
            }
            foreach ($request->file('files') as $file) {
                if (!$file || !$file->isValid()) continue;
                $safeName = now()->format('YmdHis') . '_' . Str::random(6) . '.' . strtolower($file->getClientOriginalExtension());
                $file->move($destDir, $safeName);
                $uploadedFiles[] = [
                    'name' => $file->getClientOriginalName(),
                    'url'  => asset('uploads/media/' . $safeName),
                    'ext'  => strtolower($file->getClientOriginalExtension()),
                ];
            }
        }

        // Resolve head approver for requester's department
        $deptName = $auth['dept_name'] ?? 'ไม่ระบุฝ่าย';
        $headName = 'หัวหน้าฝ่าย';
        try {
            $deptRow = DB::connection('userkmlnew')
                ->table('departments as d')
                ->leftJoin('employees as h', 'h.id', '=', 'd.head_id')
                ->where('d.name', $deptName)
                ->select(DB::raw("TRIM(CONCAT(COALESCE(h.first_name,''), ' ', COALESCE(h.last_name,''))) as head_name"))
                ->first();
            if ($deptRow && trim((string) $deptRow->head_name) !== '') {
                $headName = trim((string) $deptRow->head_name);
            }
        } catch (\Throwable $e) {
            // keep fallback
        }

        // Generate sequential code MED-YYYY-XXX
        $year = $now->year;
        $last = MediaRequest::where('request_code', 'like', "MED-{$year}-%")
            ->orderByDesc('id')
            ->first();
        $nextSeq = 1;
        if ($last && preg_match('/-(\d+)$/', $last->request_code, $m)) {
            $nextSeq = ((int) $m[1]) + 1;
        }
        $code = sprintf('MED-%d-%03d', $year, $nextSeq);

        $mediaReq = MediaRequest::create([
            'request_code'         => $code,
            'media_type'           => $type,
            'media_subtype'        => $validated['media_subtype'],
            'title'                => trim($validated['title']),
            'purpose'              => trim((string) ($validated['purpose'] ?? '')),
            'urgency'              => $validated['urgency'] ?? 'ปกติ',
            'channels'             => array_values($channels),
            'dimensions'           => trim((string) ($validated['dimensions'] ?? '')),
            'headline'             => trim((string) ($validated['headline'] ?? '')),
            'sub_headline'         => trim((string) ($validated['sub_headline'] ?? '')),
            'detail'               => trim((string) ($validated['detail'] ?? '')),
            'note'                 => trim((string) ($validated['note'] ?? '')),
            'reference_files'      => $uploadedFiles,
            'duplicated_from_code' => $validated['duplicated_from_code'] ?? null,
            'requester_id'         => $auth['id'] ?? null,
            'requester_name'       => $auth['full_name'] ?? 'พนักงาน',
            'requester_nickname'   => trim((string) ($validated['requester_nickname'] ?? '')),
            'department_name'      => $deptName,
            'head_approver_name'   => $headName,
            'sla_days'             => $slaDays,
            'revision_count'       => 0,
            'extra_days'           => 0,
            'deadline_date'        => $deadline->toDateString(),
            'requested_at'         => $now,
            'last_activity_at'     => $now,
            'is_retroactive'       => $isRetroactive,
            'actual_used_date'     => $isRetroactive ? $validated['actual_used_date'] : null,
            'retroactive_reason'   => $isRetroactive ? trim((string) $validated['retroactive_reason']) : null,
            'completeness_status'  => 'pending',
            'info_request_count'   => 0,
            'status'               => 'รอยืนยันข้อมูล',
            'approval_step'        => 1,
            'requester_signature'  => $validated['requester_signature'],
        ]);

        MediaEmailNotificationService::notifyEvent('created', $mediaReq);

        return response()->json([
            'ok'      => true,
            'message' => "ส่งคำขอจัดทำสื่อ {$code} เรียบร้อยแล้ว",
            'request' => $this->formatRequest($mediaReq->load('comments')),
        ], 201);
    }

    /**
     * POST /media/api/requests/{mediaRequest}/review
     * Admin/CC Review: completeness check (🟢/🟠/🔴 + count), approval step 2/3, status update, revision +days, comment.
     */
    public function reviewRequest(Request $request, MediaRequest $mediaRequest): JsonResponse
    {
        $auth = session('auth_employee');
        if (!$auth) {
            return response()->json(['ok' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการ'], 401);
        }

        $validated = $request->validate([
            'completeness_status' => 'nullable|in:pending,complete,need_info,incomplete',
            'status'              => 'nullable|in:รอยืนยันข้อมูล,ข้อมูลไม่ครบ,ข้อมูลครบ พร้อมดำเนินงาน,กำลังดำเนินงาน,เสร็จสิ้น,ยกเลิก',
            'approve_next_step'   => 'nullable',
            'signature'           => 'nullable|string',
            'add_revision'        => 'nullable',
            'assigned_staff_name' => 'nullable|string|max:150',
            'comment_message'     => 'nullable|string|max:2000',
            'files.*'             => 'nullable|file|mimes:png,jpg,jpeg,webp,pdf|max:10240',
        ]);
        $validated['approve_next_step'] = filter_var($request->input('approve_next_step', false), FILTER_VALIDATE_BOOLEAN);
        $validated['add_revision'] = filter_var($request->input('add_revision', false), FILTER_VALIDATE_BOOLEAN);

        $now = Carbon::now('Asia/Bangkok');
        $actorName = $auth['full_name'] ?? 'เจ้าหน้าที่ CC';
        $rbac = $this->resolveRbac($auth);
        $actorRole = $rbac['roleName'] ?? 'เจ้าหน้าที่';
        $commentType = 'general';

        if (!empty($validated['completeness_status'])) {
            $newComp = $validated['completeness_status'];
            $mediaRequest->completeness_status = $newComp;

            if ($newComp === 'need_info') {
                $mediaRequest->info_request_count = ((int) $mediaRequest->info_request_count) + 1;
                $mediaRequest->status = 'ข้อมูลไม่ครบ';
                $commentType = 'request_info';
            } elseif ($newComp === 'incomplete') {
                $mediaRequest->status = 'ยกเลิก';
                $commentType = 'status_update';
            } elseif ($newComp === 'complete') {
                $allowedCompleteStatuses = ['ข้อมูลครบ พร้อมดำเนินงาน', 'กำลังดำเนินงาน', 'เสร็จสิ้น'];
                $requestedStatus = $validated['status'] ?? $mediaRequest->status;
                $mediaRequest->status = in_array($requestedStatus, $allowedCompleteStatuses, true)
                    ? $requestedStatus
                    : 'ข้อมูลครบ พร้อมดำเนินงาน';
                if ($mediaRequest->status === 'เสร็จสิ้น' && !$mediaRequest->completed_at) {
                    $mediaRequest->completed_at = $now;
                }
                $commentType = 'status_update';
            }
        } elseif (!empty($validated['status'])) {
            $mediaRequest->status = $validated['status'];
            if ($validated['status'] === 'ข้อมูลไม่ครบ') {
                $mediaRequest->completeness_status = 'need_info';
            } elseif ($validated['status'] === 'ยกเลิก') {
                $mediaRequest->completeness_status = 'incomplete';
            } elseif (in_array($validated['status'], ['ข้อมูลครบ พร้อมดำเนินงาน', 'กำลังดำเนินงาน', 'เสร็จสิ้น'], true)) {
                $mediaRequest->completeness_status = 'complete';
            }
            if ($validated['status'] === 'เสร็จสิ้น' && !$mediaRequest->completed_at) {
                $mediaRequest->completed_at = $now;
            }
        }

        // Always bind responsible CC handler to the authenticated logged-in user
        $mediaRequest->assigned_staff_name = $actorName;

        if (!empty($validated['approve_next_step']) && $mediaRequest->approval_step < 3) {
            $nextStep = ((int) $mediaRequest->approval_step) + 1;
            if (!$this->canUserApproveStep($mediaRequest, $auth, $rbac, $nextStep)) {
                $msg = $nextStep === 3
                    ? 'เฉพาะผู้จัดการฝ่าย CC (Manager CC) หรือผู้ดูแลระบบเท่านั้นที่สามารถลงนามอนุมัติขั้นที่ 3 ได้'
                    : 'เฉพาะหัวหน้าฝ่ายของผู้ร้องขอหรือผู้ดูแลระบบเท่านั้นที่สามารถลงนามอนุมัติขั้นที่ 2 ได้';
                return response()->json(['ok' => false, 'message' => $msg], 403);
            }

            if ($mediaRequest->approval_step === 1) {
                $mediaRequest->approval_step = 2;
                $mediaRequest->head_signer_name = $actorName;
                $mediaRequest->head_signed_at = $now;
                if (!empty($validated['signature'])) {
                    $mediaRequest->head_signature = $validated['signature'];
                }
                if (!empty($validated['comment_message'])) {
                    $mediaRequest->head_note = trim($validated['comment_message']);
                }
            } elseif ($mediaRequest->approval_step === 2) {
                $mediaRequest->approval_step = 3;
                $mediaRequest->manager_cc_signer_name = $actorName;
                $mediaRequest->manager_cc_signed_at = $now;
                if (!empty($validated['signature'])) {
                    $mediaRequest->manager_cc_signature = $validated['signature'];
                }
                if (!empty($validated['comment_message'])) {
                    $mediaRequest->manager_cc_note = trim($validated['comment_message']);
                }
                if (in_array($mediaRequest->status, ['รอยืนยันข้อมูล', 'ข้อมูลครบ พร้อมดำเนินงาน'], true)) {
                    $mediaRequest->completeness_status = 'complete';
                    $mediaRequest->status = 'กำลังดำเนินงาน';
                }
            }
            $commentType = 'status_update';
        }

        if (!empty($validated['add_revision'])) {
            $revDays = self::SLA_RULES[$mediaRequest->media_type]['revision_days'] ?? 0;
            $mediaRequest->revision_count = ((int) $mediaRequest->revision_count) + 1;
            $mediaRequest->extra_days = ((int) $mediaRequest->extra_days) + $revDays;
            if ($revDays > 0 && $mediaRequest->deadline_date) {
                $mediaRequest->deadline_date = $this->addWorkingDays(
                    Carbon::parse($mediaRequest->deadline_date, 'Asia/Bangkok'),
                    $revDays
                )->toDateString();
            }
            $commentType = 'revision';
        }

        $mediaRequest->last_activity_at = $now;
        $mediaRequest->save();

        $commentFiles = $this->saveCommentAttachments($request);
        $commentText = trim((string) ($validated['comment_message'] ?? ''));

        if ($commentText !== '' || !empty($commentFiles)) {
            MediaRequestComment::create([
                'media_request_id' => $mediaRequest->id,
                'author_name'      => $actorName,
                'author_role'      => $actorRole,
                'comment_type'     => $commentType,
                'message'          => $commentText !== '' ? $commentText : 'แนบไฟล์เพิ่มเติม (' . count($commentFiles) . ' ไฟล์)',
                'attachments'      => $commentFiles,
            ]);
        }

        $emailEvent = ($mediaRequest->completeness_status === 'need_info') ? 'need_info' : 'review_updated';
        MediaEmailNotificationService::notifyEvent($emailEvent, $mediaRequest, ['note' => $commentText]);

        return response()->json([
            'ok'      => true,
            'message' => "อัปเดตคำขอ {$mediaRequest->request_code} เรียบร้อยแล้ว",
            'request' => $this->formatRequest($mediaRequest->fresh('comments')),
        ]);
    }

    /**
     * POST /media/api/requests/{mediaRequest}/approve
     * Dedicated 3-Step Approval Endpoint with strict RBAC:
     * Step 2 = Department Head (ผู้จัดการฝ่ายของผู้ร้องขอ)
     * Step 3 = Manager CC (ผู้จัดการฝ่าย CC — required for normal & retroactive approval)
     */
    public function approveStep(Request $request, MediaRequest $mediaRequest): JsonResponse
    {
        $auth = session('auth_employee');
        if (!$auth) {
            return response()->json(['ok' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนลงนามอนุมัติ'], 401);
        }

        if (in_array($mediaRequest->status, ['เสร็จสิ้น', 'ยกเลิก'], true)) {
            return response()->json(['ok' => false, 'message' => 'คำขอนี้ปิดงานหรือถูกยกเลิกแล้ว'], 422);
        }

        if ((int) $mediaRequest->approval_step >= 3) {
            return response()->json(['ok' => false, 'message' => 'คำขอนี้ได้รับการอนุมัติครบทั้ง 3 ขั้นตอนแล้ว'], 422);
        }

        $validated = $request->validate([
            'decision'  => 'required|in:approve,reject',
            'note'      => 'nullable|string|max:1500',
            'signature' => 'nullable|string',
        ]);

        $rbac = $this->resolveRbac($auth);
        $nextStep = ((int) $mediaRequest->approval_step) + 1;

        if (!$this->canUserApproveStep($mediaRequest, $auth, $rbac, $nextStep)) {
            $msg = $nextStep === 3
                ? 'เฉพาะผู้จัดการฝ่าย CC (Manager CC) หรือผู้ดูแลระบบเท่านั้นที่สามารถลงนามอนุมัติขั้นที่ 3 ได้'
                : 'เฉพาะหัวหน้าฝ่ายของผู้ร้องขอหรือผู้ดูแลระบบเท่านั้นที่สามารถลงนามอนุมัติขั้นที่ 2 ได้';
            return response()->json(['ok' => false, 'message' => $msg], 403);
        }

        $decision = $validated['decision'];
        $note = trim((string) ($validated['note'] ?? ''));
        $signature = $validated['signature'] ?? null;

        if ($decision === 'approve' && empty($signature)) {
            return response()->json(['ok' => false, 'message' => 'กรุณาวาดลายเซ็นดิจิทัลก่อนยืนยันการอนุมัติ'], 422);
        }
        if ($decision === 'reject' && $note === '') {
            return response()->json(['ok' => false, 'message' => 'กรุณาระบุเหตุผลประกอบการไม่อนุมัติ'], 422);
        }

        $now = Carbon::now('Asia/Bangkok');
        $actorName = $auth['full_name'] ?? 'ผู้อนุมัติ';
        $stepLabel = $nextStep === 2 ? 'ผู้จัดการฝ่าย (ขั้นที่ 2)' : 'ผู้จัดการฝ่าย CC (ขั้นที่ 3)';

        if ($decision === 'reject') {
            if ($nextStep === 2) {
                $mediaRequest->head_signer_name = $actorName;
                $mediaRequest->head_signed_at = $now;
                $mediaRequest->head_note = $note;
            } else {
                $mediaRequest->manager_cc_signer_name = $actorName;
                $mediaRequest->manager_cc_signed_at = $now;
                $mediaRequest->manager_cc_note = $note;
            }
            $mediaRequest->completeness_status = 'incomplete';
            $mediaRequest->status = 'ยกเลิก';
            $mediaRequest->last_activity_at = $now;
            $mediaRequest->save();

            MediaRequestComment::create([
                'media_request_id' => $mediaRequest->id,
                'author_name'      => $actorName,
                'author_role'      => $stepLabel,
                'comment_type'     => 'status_update',
                'message'          => "ไม่อนุมัติคำขอใน{$stepLabel}: {$note}",
            ]);

            MediaEmailNotificationService::notifyEvent('rejected', $mediaRequest, ['note' => $note]);

            return response()->json([
                'ok'      => true,
                'message' => "บันทึกไม่อนุมัติคำขอ {$mediaRequest->request_code} เรียบร้อยแล้ว",
                'request' => $this->formatRequest($mediaRequest->fresh('comments')),
            ]);
        }

        // Approve Step 2 or Step 3
        if ($nextStep === 2) {
            $mediaRequest->approval_step = 2;
            $mediaRequest->head_signer_name = $actorName;
            $mediaRequest->head_signature = $signature;
            $mediaRequest->head_signed_at = $now;
            $mediaRequest->head_note = $note;
        } else {
            $mediaRequest->approval_step = 3;
            $mediaRequest->manager_cc_signer_name = $actorName;
            $mediaRequest->manager_cc_signature = $signature;
            $mediaRequest->manager_cc_signed_at = $now;
            $mediaRequest->manager_cc_note = $note;
            if (in_array($mediaRequest->status, ['รอยืนยันข้อมูล', 'ข้อมูลครบ พร้อมดำเนินงาน'], true)) {
                $mediaRequest->completeness_status = 'complete';
                $mediaRequest->status = 'กำลังดำเนินงาน';
            }
        }

        $mediaRequest->last_activity_at = $now;
        $mediaRequest->save();

        $commentMsg = $note !== ''
            ? "ลงนามอนุมัติ{$stepLabel}เรียบร้อยแล้ว — หมายเหตุ: {$note}"
            : "ลงนามอนุมัติ{$stepLabel}เรียบร้อยแล้ว";

        MediaRequestComment::create([
            'media_request_id' => $mediaRequest->id,
            'author_name'      => $actorName,
            'author_role'      => $stepLabel,
            'comment_type'     => 'status_update',
            'message'          => $commentMsg,
        ]);

        MediaEmailNotificationService::notifyEvent($nextStep === 2 ? 'approved_step2' : 'approved_step3', $mediaRequest, ['note' => $note]);

        return response()->json([
            'ok'      => true,
            'message' => "ลงนามอนุมัติ {$mediaRequest->request_code} ({$stepLabel}) เรียบร้อยแล้ว",
            'request' => $this->formatRequest($mediaRequest->fresh('comments')),
        ]);
    }

    private function canUserApproveStep(MediaRequest $mediaRequest, array $auth, array $rbac, int $targetStep): bool
    {
        $roleSlug = $rbac['roleSlug'] ?? 'staff';
        $actorName = trim((string) ($auth['full_name'] ?? ''));
        $actorDept = trim((string) ($auth['dept_name'] ?? ''));

        if (in_array($roleSlug, ['super_admin', 'system_admin'], true)) {
            return true;
        }

        if ($targetStep === 2) {
            $isNamedHead = $actorName !== '' && trim((string) ($mediaRequest->head_approver_name ?? '')) === $actorName;
            $isDeptHeadOfDept = $roleSlug === 'dept_head'
                && $actorDept !== ''
                && trim((string) ($mediaRequest->department_name ?? '')) === $actorDept;
            return $isNamedHead || $isDeptHeadOfDept;
        }

        if ($targetStep === 3) {
            return $roleSlug === 'manager_cc';
        }

        return false;
    }

    /**
     * POST /media/api/services — Create a new Media Service Type & SLA
     */
    public function storeService(Request $request): JsonResponse
    {
        if (!session('auth_employee')) {
            return response()->json(['ok' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการ'], 401);
        }

        $v = $request->validate([
            'media_type'     => 'required|in:graphic,video,photo',
            'subtype'        => 'required|string|max:120',
            'description'    => 'nullable|string|max:500',
            'icon'           => 'nullable|string|max:60',
            'sla_days'       => 'required|integer|min:1|max:90',
            'revision_days'  => 'nullable|integer|min:0|max:30',
            'revision_note'  => 'nullable|string|max:120',
            'is_active'      => 'nullable|boolean',
        ]);

        $labels = ['graphic' => 'งานกราฟิก', 'video' => 'งานวิดีโอ', 'photo' => 'งานถ่ายภาพ'];
        $defaultIcons = ['graphic' => 'fa-palette', 'video' => 'fa-film', 'photo' => 'fa-camera'];
        $revDays = (int) ($v['revision_days'] ?? 0);

        $svc = MediaService::create([
            'media_type'     => $v['media_type'],
            'category_label' => $labels[$v['media_type']],
            'subtype'        => trim($v['subtype']),
            'description'    => trim((string) ($v['description'] ?? '')),
            'icon'           => trim((string) ($v['icon'] ?? '')) ?: $defaultIcons[$v['media_type']],
            'sla_days'       => (int) $v['sla_days'],
            'revision_days'  => $revDays,
            'revision_note'  => trim((string) ($v['revision_note'] ?? '')) ?: ($revDays > 0 ? "แก้ไข +{$revDays} วันทำการ" : 'ตามกำหนด SLA'),
            'is_active'      => $v['is_active'] ?? true,
            'sort_order'     => ((int) MediaService::max('sort_order')) + 1,
        ]);

        return response()->json(['ok' => true, 'message' => 'เพิ่มประเภทสื่อเรียบร้อยแล้ว', 'service' => $svc], 201);
    }

    /**
     * PUT /media/api/services/{service} — Update Media Service Type & SLA
     */
    public function updateService(Request $request, MediaService $service): JsonResponse
    {
        if (!session('auth_employee')) {
            return response()->json(['ok' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการ'], 401);
        }

        $v = $request->validate([
            'media_type'     => 'required|in:graphic,video,photo',
            'subtype'        => 'required|string|max:120',
            'description'    => 'nullable|string|max:500',
            'icon'           => 'nullable|string|max:60',
            'sla_days'       => 'required|integer|min:1|max:90',
            'revision_days'  => 'nullable|integer|min:0|max:30',
            'revision_note'  => 'nullable|string|max:120',
            'is_active'      => 'nullable|boolean',
        ]);

        $labels = ['graphic' => 'งานกราฟิก', 'video' => 'งานวิดีโอ', 'photo' => 'งานถ่ายภาพ'];
        $revDays = (int) ($v['revision_days'] ?? 0);

        $service->update([
            'media_type'     => $v['media_type'],
            'category_label' => $labels[$v['media_type']],
            'subtype'        => trim($v['subtype']),
            'description'    => trim((string) ($v['description'] ?? '')),
            'icon'           => trim((string) ($v['icon'] ?? '')) ?: $service->icon,
            'sla_days'       => (int) $v['sla_days'],
            'revision_days'  => $revDays,
            'revision_note'  => trim((string) ($v['revision_note'] ?? '')) ?: ($revDays > 0 ? "แก้ไข +{$revDays} วันทำการ" : 'ตามกำหนด SLA'),
            'is_active'      => array_key_exists('is_active', $v) ? (bool) $v['is_active'] : $service->is_active,
        ]);

        return response()->json(['ok' => true, 'message' => 'บันทึกการแก้ไขประเภทสื่อแล้ว', 'service' => $service]);
    }

    /**
     * DELETE /media/api/services/{service} — Delete Media Service Type
     */
    public function destroyService(MediaService $service): JsonResponse
    {
        if (!session('auth_employee')) {
            return response()->json(['ok' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการ'], 401);
        }
        $service->delete();
        return response()->json(['ok' => true, 'message' => 'ลบประเภทสื่อเรียบร้อยแล้ว']);
    }

    /**
     * POST /media/api/requests/{mediaRequest}/comment
     * Two-way comment / feedback between requester and production team with image/PDF attachments (Memo Item 8).
     */
    public function addComment(Request $request, MediaRequest $mediaRequest): JsonResponse
    {
        $auth = session('auth_employee');
        if (!$auth) {
            return response()->json(['ok' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนส่งความคิดเห็น'], 401);
        }

        $v = $request->validate([
            'message' => 'nullable|string|max:2000',
            'files.*' => 'nullable|file|mimes:png,jpg,jpeg,webp,pdf|max:10240',
        ]);

        $attachments = $this->saveCommentAttachments($request);
        $msg = trim((string) ($v['message'] ?? ''));

        if ($msg === '' && empty($attachments)) {
            return response()->json(['ok' => false, 'message' => 'กรุณาพิมพ์ข้อความหรือแนบไฟล์รูป/PDF อย่างน้อย 1 รายการ'], 422);
        }

        $rbac = $this->resolveRbac($auth);
        $now = Carbon::now('Asia/Bangkok');

        MediaRequestComment::create([
            'media_request_id' => $mediaRequest->id,
            'author_name'      => $auth['full_name'] ?? 'พนักงาน',
            'author_role'      => $rbac['roleName'] ?? 'ผู้ร้องขอ',
            'comment_type'     => 'general',
            'message'          => $msg !== '' ? $msg : 'แนบไฟล์เพิ่มเติม (' . count($attachments) . ' ไฟล์)',
            'attachments'      => $attachments,
        ]);

        $mediaRequest->last_activity_at = $now;
        $mediaRequest->save();

        MediaEmailNotificationService::notifyEvent('comment_added', $mediaRequest, [
            'actor_name' => $auth['full_name'] ?? 'พนักงาน',
            'note'       => $msg,
        ]);

        return response()->json([
            'ok'      => true,
            'message' => 'ส่งข้อความเรียบร้อยแล้ว',
            'request' => $this->formatRequest($mediaRequest->fresh('comments')),
        ]);
    }

    private function saveCommentAttachments(Request $request): array
    {
        $saved = [];
        if (!$request->hasFile('files')) {
            return $saved;
        }
        $destDir = public_path('uploads/media/comments');
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0775, true);
        }
        foreach ($request->file('files') as $file) {
            if (!$file || !$file->isValid()) continue;
            $ext = strtolower($file->getClientOriginalExtension());
            $safeName = now()->format('YmdHis') . '_' . Str::random(6) . '.' . $ext;
            $file->move($destDir, $safeName);
            $saved[] = [
                'name'    => $file->getClientOriginalName(),
                'url'     => asset('uploads/media/comments/' . $safeName),
                'ext'     => $ext,
                'isImage' => in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true),
            ];
        }
        return $saved;
    }

    /**
     * POST /media/api/requests/{mediaRequest}/confirm
     * Requester confirms final delivery -> เสร็จสิ้น (Memo Item 5).
     */
    public function confirmComplete(Request $request, MediaRequest $mediaRequest): JsonResponse
    {
        $auth = session('auth_employee');
        if (!$auth) {
            return response()->json(['ok' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนยืนยันรับงาน'], 401);
        }

        $v = $request->validate([
            'satisfaction_rating'  => 'nullable|integer|min:1|max:5',
            'satisfaction_comment' => 'nullable|string|max:1000',
        ]);

        $now = Carbon::now('Asia/Bangkok');
        $actorName = $auth['full_name'] ?? 'ผู้ร้องขอ';
        $rating = isset($v['satisfaction_rating']) ? (int) $v['satisfaction_rating'] : null;
        $fb = trim((string) ($v['satisfaction_comment'] ?? ''));

        $mediaRequest->status = 'เสร็จสิ้น';
        $mediaRequest->completed_at = $mediaRequest->completed_at ?? $now;
        $mediaRequest->requester_confirmed_at = $now;
        if ($rating !== null) {
            $mediaRequest->satisfaction_rating = $rating;
        }
        if ($fb !== '') {
            $mediaRequest->satisfaction_comment = $fb;
        }
        $mediaRequest->last_activity_at = $now;
        $mediaRequest->save();

        $confirmMsg = 'ผู้ร้องขอยืนยันตรวจรับงานสื่อเรียบร้อยแล้ว (ปิดงานเสร็จสิ้น)';
        if ($rating !== null) {
            $confirmMsg .= " • ประเมินความพึงพอใจ {$rating}/5 ดาว";
        }
        if ($fb !== '') {
            $confirmMsg .= " — {$fb}";
        }

        MediaRequestComment::create([
            'media_request_id' => $mediaRequest->id,
            'author_name'      => $actorName,
            'author_role'      => 'ผู้ร้องขอ',
            'comment_type'     => 'status_update',
            'message'          => $confirmMsg,
        ]);

        MediaEmailNotificationService::notifyEvent('confirmed_complete', $mediaRequest);

        return response()->json([
            'ok'      => true,
            'message' => "ยืนยันรับงาน {$mediaRequest->request_code} เสร็จสิ้นเรียบร้อยแล้ว",
            'request' => $this->formatRequest($mediaRequest->fresh('comments')),
        ]);
    }

    /**
     * GET /media/report/export
     * Export filtered CC Media Requests as .xlsx, .csv, or A4 Portrait .pdf (Memo Item 9).
     */
    public function exportReport(Request $request)
    {
        $format = strtolower((string) $request->query('format', 'xlsx'));
        $type = (string) $request->query('media_type', 'all');
        $subtype = trim((string) $request->query('media_subtype', 'all'));
        $status = (string) $request->query('status', 'all');
        $dept = (string) $request->query('dept', 'all');
        $requester = trim((string) $request->query('requester', ''));
        $retro = (string) $request->query('retroactive', 'all');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $allFields = [
            'code'                => 'เลขที่คำขอ',
            'requested_at'        => 'วันที่ส่งคำขอ',
            'media_type'          => 'ประเภทสื่อ',
            'media_subtype'       => 'รูปแบบงาน',
            'title'               => 'ชื่องาน / โปรเจกต์',
            'department_name'     => 'ฝ่าย / แผนก',
            'requester_name'      => 'ผู้ร้องขอ',
            'assigned_staff'      => 'ผู้รับผิดชอบ (CC)',
            'deadline_date'       => 'กำหนดส่ง (SLA)',
            'status'              => 'สถานะงาน',
            'info_request_count'  => 'จำนวนครั้งขอข้อมูล',
            'revision_count'      => 'จำนวนครั้งแก้ไข',
            'delay_days'          => 'จำนวนวันล่าช้า',
            'satisfaction_rating' => 'ความพึงพอใจ (ดาว)',
            'is_retroactive'      => 'งานย้อนหลัง',
        ];

        $rawCols = (string) $request->query('columns', '');
        $selectedKeys = array_values(array_filter(
            explode(',', $rawCols),
            fn ($k) => isset($allFields[$k])
        ));
        if (empty($selectedKeys)) {
            $selectedKeys = array_keys($allFields);
        }

        $query = MediaRequest::orderByDesc('requested_at');
        if ($type !== 'all' && $type !== '') {
            $query->where('media_type', $type);
        }
        if ($subtype !== 'all' && $subtype !== '') {
            $query->where('media_subtype', $subtype);
        }
        if ($status !== 'all' && $status !== '') {
            $query->where('status', $status);
        }
        if ($dept !== 'all' && $dept !== '') {
            $query->where('department_name', $dept);
        }
        if ($requester !== '' && $requester !== 'all') {
            $query->where('requester_name', 'like', '%' . $requester . '%');
        }
        if ($retro === 'yes') {
            $query->where('is_retroactive', true);
        } elseif ($retro === 'no') {
            $query->where('is_retroactive', false);
        }
        if ($dateFrom !== '') {
            $query->whereDate('requested_at', '>=', $dateFrom);
        }
        if ($dateTo !== '') {
            $query->whereDate('requested_at', '<=', $dateTo);
        }

        $records = $query->get();
        $today = Carbon::now('Asia/Bangkok')->startOfDay();
        $thaiMonths = [1 => 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $fmtDate = function ($d) use ($thaiMonths) {
            if (!$d) return '—';
            $c = $d instanceof Carbon ? $d->timezone('Asia/Bangkok') : Carbon::parse($d, 'Asia/Bangkok');
            return $c->day . ' ' . $thaiMonths[$c->month] . ' ' . ($c->year + 543);
        };

        $rows = [];
        $totalDelay = 0;
        $onTimeCount = 0;
        $finishedCount = 0;
        foreach ($records as $r) {
            $deadline = $r->deadline_date ? Carbon::parse($r->deadline_date, 'Asia/Bangkok')->startOfDay() : null;
            $refDate = $r->completed_at ? $r->completed_at->timezone('Asia/Bangkok')->startOfDay() : $today;
            $delayDays = 0;
            if ($deadline && $r->status !== 'ยกเลิก' && $refDate->gt($deadline)) {
                $delayDays = $deadline->diffInDays($refDate);
            }
            if ($r->status === 'เสร็จสิ้น') {
                $finishedCount++;
                if ($delayDays === 0) $onTimeCount++;
            }
            $totalDelay += $delayDays;

            $rowMap = [
                'code'               => $r->request_code,
                'requested_at'       => $fmtDate($r->requested_at),
                'media_type'         => self::SLA_RULES[$r->media_type]['label'] ?? $r->media_type,
                'media_subtype'      => $r->media_subtype,
                'title'              => $r->title,
                'department_name'    => $r->department_name,
                'requester_name'     => $r->requester_name,
                'assigned_staff'     => $r->assigned_staff_name ?: 'ยังไม่มอบหมาย',
                'deadline_date'      => $fmtDate($r->deadline_date),
                'status'             => $r->status,
                'info_request_count' => (int) $r->info_request_count,
                'revision_count'      => (int) $r->revision_count,
                'delay_days'          => $delayDays,
                'satisfaction_rating' => $r->satisfaction_rating ? ((int) $r->satisfaction_rating . ' / 5') : '—',
                'is_retroactive'      => $r->is_retroactive ? 'ย้อนหลัง' : 'ปกติ',
            ];

            $ordered = [];
            foreach ($selectedKeys as $k) {
                $ordered[] = $rowMap[$k];
            }
            $rows[] = $ordered;
        }

        $headers = array_map(fn ($k) => $allFields[$k], $selectedKeys);
        $beYear = substr((string) (Carbon::now('Asia/Bangkok')->year + 543), -2);
        $baseName = 'รายงานคำขอจัดทำสื่อ_' . $thaiMonths[Carbon::now('Asia/Bangkok')->month] . $beYear;

        if ($format === 'pdf') {
            return view('media.report_pdf', [
                'headers'       => $headers,
                'rows'          => $rows,
                'totalCount'    => $records->count(),
                'finishedCount' => $finishedCount,
                'onTimeRate'    => $finishedCount > 0 ? round(($onTimeCount / $finishedCount) * 100, 1) : 100,
                'retroCount'    => $records->where('is_retroactive', true)->count(),
                'avgInfoReqs'   => $records->count() > 0 ? round($records->avg('info_request_count'), 2) : 0,
                'generatedAt'   => $fmtDate(Carbon::now('Asia/Bangkok')),
                'dateRangeText' => ($dateFrom || $dateTo) ? ($fmtDate($dateFrom ?: null) . ' – ' . $fmtDate($dateTo ?: null)) : 'ทั้งหมดทุกช่วงเวลา',
            ]);
        }

        if ($format === 'csv') {
            $csv = "\xEF\xBB\xBF";
            $out = fopen('php://temp', 'r+');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            rewind($out);
            $csv .= stream_get_contents($out);
            fclose($out);

            return response($csv, 200, [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $baseName . '.csv"',
            ]);
        }

        // Default: real multi-sheet .xlsx via SimpleXlsxExporter (Sheet 1: Summary, Sheet 2: Detailed Table)
        $dateRangeText = ($dateFrom || $dateTo) ? ($fmtDate($dateFrom ?: null) . ' – ' . $fmtDate($dateTo ?: null)) : 'ทั้งหมดทุกช่วงเวลา';
        $totalCount = $records->count();
        $onTimeRate = $finishedCount > 0 ? round(($onTimeCount / $finishedCount) * 100, 1) : 100;
        $retroCount = $records->where('is_retroactive', true)->count();
        $avgInfoReqs = $totalCount > 0 ? round((float) $records->avg('info_request_count'), 2) : 0;
        $rated = $records->filter(fn ($r) => !is_null($r->satisfaction_rating));
        $avgSat = $rated->count() > 0 ? round((float) $rated->avg('satisfaction_rating'), 2) : 0;

        // Average turnaround days (requested_at -> completed_at)
        $turnaroundDays = [];
        $quarters = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
        $staffStats = [];
        foreach ($records as $r) {
            if ($r->requested_at) {
                $m = (int) $r->requested_at->timezone('Asia/Bangkok')->month;
                $q = (int) ceil($m / 3);
                $quarters[$q] = ($quarters[$q] ?? 0) + 1;
            }
            if ($r->requested_at && $r->completed_at) {
                $turnaroundDays[] = max(0, $r->requested_at->diffInHours($r->completed_at) / 24);
            }
            $st = trim((string) ($r->assigned_staff_name ?: 'ยังไม่มอบหมาย'));
            if (!isset($staffStats[$st])) $staffStats[$st] = ['total' => 0, 'done' => 0];
            $staffStats[$st]['total']++;
            if ($r->status === 'เสร็จสิ้น') $staffStats[$st]['done']++;
        }
        $avgTurnaround = count($turnaroundDays) > 0 ? round(array_sum($turnaroundDays) / count($turnaroundDays), 1) : 0;

        $summaryRows = [
            ['ภาพรวม KPI', 'จำนวนคำขอจัดทำสื่อทั้งหมด', $totalCount, 'รายการ'],
            ['ภาพรวม KPI', 'งานเสร็จสิ้นแล้ว', $finishedCount, 'รายการ'],
            ['ภาพรวม KPI', 'อัตราเสร็จตามกำหนด (SLA Target ≥ 90%)', $onTimeRate . '%', 'ร้อยละ'],
            ['ภาพรวม KPI', 'เวลาเฉลี่ยตั้งแต่รับงานจนจบงาน', $avgTurnaround, 'วัน'],
            ['ภาพรวม KPI', 'จำนวนครั้งขอข้อมูลเพิ่มเฉลี่ย', $avgInfoReqs, 'ครั้ง / งาน'],
            ['ภาพรวม KPI', 'ความพึงพอใจเฉลี่ย (Target ≥ 4.5)', $rated->count() > 0 ? ($avgSat . ' / 5.00') : 'ยังไม่มีผลประเมิน', 'ดาว (' . $rated->count() . ' งาน)'],
            ['ภาพรวม KPI', 'งานขอย้อนหลัง (Retroactive)', $retroCount, 'รายการ'],
            ['ประเภทสื่อ', 'งานกราฟิก (Graphic)', $records->where('media_type', 'graphic')->count(), 'รายการ'],
            ['ประเภทสื่อ', 'งานวิดีโอ (Video)', $records->where('media_type', 'video')->count(), 'รายการ'],
            ['ประเภทสื่อ', 'งานถ่ายภาพ (Photo)', $records->where('media_type', 'photo')->count(), 'รายการ'],
            ['รายไตรมาส', 'ไตรมาส 1 (ม.ค. – มี.ค.)', $quarters[1], 'รายการ'],
            ['รายไตรมาส', 'ไตรมาส 2 (เม.ย. – มิ.ย.)', $quarters[2], 'รายการ'],
            ['รายไตรมาส', 'ไตรมาส 3 (ก.ค. – ก.ย.)', $quarters[3], 'รายการ'],
            ['รายไตรมาส', 'ไตรมาส 4 (ต.ค. – ธ.ค.)', $quarters[4], 'รายการ'],
        ];
        foreach ($staffStats as $stName => $stData) {
            $summaryRows[] = ['สถิติทีม CC', $stName, $stData['total'], 'เสร็จแล้ว ' . $stData['done'] . ' งาน'];
        }

        $xlsxBinary = SimpleXlsxExporter::buildMultiSheet([
            [
                'sheetTitle'     => 'Summary',
                'reportTitle'    => 'สรุปภาพรวม KPI และสถิติระบบขอจัดทำสื่อ (Kumwell CC Media Summary)',
                'reportSubtitle' => 'ช่วงเวลา: ' . $dateRangeText . ' | ออกรายงานเมื่อ ' . $fmtDate(Carbon::now('Asia/Bangkok')),
                'headers'        => ['หมวดสรุป', 'ตัวชี้วัด / รายการ', 'จำนวน / ค่าเฉลี่ย', 'หน่วย / หมายเหตุ'],
                'rows'           => $summaryRows,
            ],
            [
                'sheetTitle'     => 'CC Media Report',
                'reportTitle'    => 'รายงานรายการคำขอจัดทำสื่อประชาสัมพันธ์ (Kumwell CC Media Request)',
                'reportSubtitle' => 'ช่วงเวลา: ' . $dateRangeText . ' | จำนวนทั้งหมด ' . $totalCount . ' รายการ | ออกรายงานเมื่อ ' . $fmtDate(Carbon::now('Asia/Bangkok')),
                'headers'        => $headers,
                'rows'           => $rows,
            ],
        ]);
        return response($xlsxBinary, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $baseName . '.xlsx"',
        ]);
    }

    private function addWorkingDays(Carbon $date, int $workingDays): Carbon
    {
        $cursor = $date->copy();
        $added = 0;
        while ($added < $workingDays) {
            $cursor->addDay();
            if (!$cursor->isWeekend()) {
                $added++;
            }
        }
        return $cursor;
    }

    private function formatRequest(MediaRequest $r): array
    {
        return [
            'id'                   => $r->id,
            'code'                 => $r->request_code,
            'mediaType'            => $r->media_type,
            'mediaTypeLabel'       => self::SLA_RULES[$r->media_type]['label'] ?? $r->media_type,
            'mediaSubtype'         => $r->media_subtype,
            'title'                => $r->title,
            'purpose'              => $r->purpose ?? '',
            'urgency'              => $r->urgency,
            'channels'             => $r->channels ?? [],
            'dimensions'           => $r->dimensions ?? '',
            'headline'             => $r->headline ?? '',
            'subHeadline'          => $r->sub_headline ?? '',
            'detail'               => $r->detail ?? '',
            'note'                 => $r->note ?? '',
            'referenceFiles'       => $r->reference_files ?? [],
            'duplicatedFromCode'   => $r->duplicated_from_code,
            'requesterId'          => $r->requester_id,
            'requesterName'        => $r->requester_name,
            'requesterNickname'    => $r->requester_nickname ?? '',
            'departmentName'       => $r->department_name,
            'headApproverName'     => $r->head_approver_name ?? 'หัวหน้าฝ่าย',
            'assignedStaffName'    => $r->assigned_staff_name ?? '',
            'slaDays'              => (int) $r->sla_days,
            'revisionCount'        => (int) $r->revision_count,
            'extraDays'            => (int) $r->extra_days,
            'deadlineDate'         => $r->deadline_date?->toDateString(),
            'requestedAt'          => $r->requested_at?->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
            'completedAt'          => $r->completed_at?->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
            'requesterConfirmedAt' => $r->requester_confirmed_at?->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
            'satisfactionRating'   => $r->satisfaction_rating ? (int) $r->satisfaction_rating : null,
            'satisfactionComment'  => $r->satisfaction_comment ?? '',
            'lastActivityAt'       => $r->last_activity_at?->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
            'isRetroactive'        => (bool) $r->is_retroactive,
            'actualUsedDate'       => $r->actual_used_date?->toDateString(),
            'retroactiveReason'    => $r->retroactive_reason ?? '',
            'completenessStatus'   => $r->completeness_status,
            'infoRequestCount'     => (int) $r->info_request_count,
            'status'               => $r->status,
            'approvalStep'         => (int) $r->approval_step,
            'requesterSignature'   => $r->requester_signature,
            'headSignerName'       => $r->head_signer_name,
            'headSignature'        => $r->head_signature,
            'headSignedAt'         => $r->head_signed_at?->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
            'headNote'             => $r->head_note ?? '',
            'managerCcSignerName'  => $r->manager_cc_signer_name,
            'managerCcSignature'   => $r->manager_cc_signature,
            'managerCcSignedAt'    => $r->manager_cc_signed_at?->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
            'managerCcNote'        => $r->manager_cc_note ?? '',
            'comments'             => $r->comments->map(fn (MediaRequestComment $c) => [
                'id'          => $c->id,
                'authorName'  => $c->author_name,
                'authorRole'  => $c->author_role ?? '',
                'commentType' => $c->comment_type,
                'message'     => $c->message,
                'attachments' => $c->attachments ?? [],
                'createdAt'   => $c->created_at?->timezone('Asia/Bangkok')->format('Y-m-d H:i:s'),
            ])->values()->all(),
        ];
    }

    private function resolveRbac(?array $authSession): array
    {
        if (!$authSession) {
            return [
                'isAuthenticated' => false,
                'roleSlug'        => 'guest',
                'roleName'        => 'ผู้เยี่ยมชม',
                'permissions'     => [],
                'isDeptHead'      => false,
                'isManagerCc'     => false,
                'isCcStaff'       => false,
                'canApproveStep2' => false,
                'canApproveStep3' => false,
            ];
        }

        $empCode = (string) ($authSession['emp_code'] ?? '');
        $deptId = (string) ($authSession['dept_id'] ?? '');
        $empId = isset($authSession['id']) ? (int) $authSession['id'] : 0;
        $role = null;
        $autoDeptHead = false;

        try {
            if ($empCode !== '') {
                $assign = CcRoleAssignment::with('role')
                    ->where('target_type', 'employee')
                    ->where('target_key', $empCode)
                    ->first();
                if ($assign && $assign->role) {
                    $role = $assign->role;
                }
            }
            if (!$role && $deptId !== '') {
                $assign = CcRoleAssignment::with('role')
                    ->where('target_type', 'department')
                    ->where('target_key', $deptId)
                    ->first();
                if ($assign && $assign->role) {
                    $role = $assign->role;
                }
            }
            if (!$role && $empId > 0) {
                // Auto-detect Department Head from appkum_user.departments (read-only)
                try {
                    $isHead = DB::connection('userkmlnew')
                        ->table('departments')
                        ->where(function ($q) use ($empId) {
                            $q->where('head_id', $empId);
                        })
                        ->exists();
                    if ($isHead) {
                        $autoDeptHead = true;
                        $role = CcRole::where('slug', 'dept_head')->first();
                    }
                } catch (\Throwable $e) {
                    // Fallback to manager_id if schema uses manager_id
                    try {
                        $isHead = DB::connection('userkmlnew')
                            ->table('departments')
                            ->where('manager_id', $empId)
                            ->exists();
                        if ($isHead) {
                            $autoDeptHead = true;
                            $role = CcRole::where('slug', 'dept_head')->first();
                        }
                    } catch (\Throwable $e2) {}
                }
            }
            if (!$role && !$autoDeptHead) {
                $role = CcRole::where('slug', 'staff')->first();
            }
        } catch (\Throwable $e) {
            $role = null;
        }

        $roleSlug = $role->slug ?? ($autoDeptHead ? 'dept_head' : 'staff');
        $roleName = $role->name ?? ($autoDeptHead ? 'หัวหน้าฝ่าย / ผู้อนุมัติ (Dept Head)' : 'พนักงานทั่วไป');
        $isSuperAdmin = in_array($roleSlug, ['super_admin', 'system_admin'], true);
        $isManagerCc = $roleSlug === 'manager_cc' || $isSuperAdmin;
        $isDeptHead = $roleSlug === 'dept_head' || $autoDeptHead;
        $isCcStaff = in_array($roleSlug, ['admin_cc', 'manager_cc', 'super_admin', 'system_admin'], true);

        return [
            'isAuthenticated' => true,
            'roleSlug'        => $roleSlug,
            'roleName'        => $roleName,
            'permissions'     => is_array($role?->permissions) ? $role->permissions : ['create_request', 'view_own_requests'],
            'isDeptHead'      => $isDeptHead,
            'isManagerCc'     => $isManagerCc,
            'isCcStaff'       => $isCcStaff,
            'canApproveStep2' => $isDeptHead || $isSuperAdmin,
            'canApproveStep3' => $isManagerCc,
        ];
    }

    private function buildNotifications(array $requests, array $authSafe, array $rbac): array
    {
        $notifs = [];
        $fullName = trim((string) ($authSafe['full_name'] ?? ''));
        $roleSlug = $rbac['roleSlug'] ?? 'staff';
        $isCcOrAdmin = in_array($roleSlug, ['super_admin', 'system_admin', 'manager_cc', 'admin_cc'], true);

        foreach ($requests as $r) {
            $isOwner = $fullName !== '' && $r['requesterName'] === $fullName;
            $isHead = $fullName !== '' && $r['headApproverName'] === $fullName;
            $isAssigned = $fullName !== '' && ($r['assignedStaffName'] ?? '') === $fullName;
            $isRelated = $isOwner || $isHead || $isAssigned || $isCcOrAdmin;

            if (!$isRelated) {
                continue;
            }

            // 1. Latest comment notifications (Incoming from others vs Outgoing sent by me)
            $comments = $r['comments'] ?? [];
            if (!empty($comments)) {
                $latest = end($comments);
                $attCount = count($latest['attachments'] ?? []);
                $attSuffix = $attCount > 0 ? " (แนบ {$attCount} ไฟล์)" : '';
                $fromMe = $fullName !== '' && trim((string) ($latest['authorName'] ?? '')) === $fullName;

                if ($fromMe) {
                    $recipientLabel = $isOwner ? 'ฝ่ายผลิต CC' : ($r['requesterName'] ?: 'ผู้ร้องขอ');
                    $notifs[] = [
                        'id'        => 'med-cmt-out-' . $latest['id'],
                        'requestId' => $r['id'],
                        'direction' => 'outgoing',
                        'severity'  => 'info',
                        'title'     => "คุณส่งข้อความถึง {$recipientLabel} ({$r['code']})",
                        'message'   => Str::limit((string) $latest['message'], 90) . $attSuffix,
                        'time'      => $latest['createdAt'] ?? '',
                    ];
                } else {
                    $notifs[] = [
                        'id'        => 'med-cmt-in-' . $latest['id'],
                        'requestId' => $r['id'],
                        'direction' => 'incoming',
                        'severity'  => ($latest['commentType'] ?? '') === 'request_info' ? 'warning' : 'info',
                        'title'     => "{$latest['authorName']} ส่งข้อความถึงคุณ ({$r['code']})",
                        'message'   => Str::limit((string) $latest['message'], 90) . $attSuffix,
                        'time'      => $latest['createdAt'] ?? '',
                    ];
                }
            }

            if (in_array($r['status'], ['เสร็จสิ้น', 'ยกเลิก'], true)) {
                continue;
            }

            // 2. Request workflow notifications (Incoming action needed vs Outgoing request sent by me)
            if ($isOwner) {
                $notifs[] = [
                    'id'        => 'med-own-out-' . $r['id'],
                    'requestId' => $r['id'],
                    'direction' => $r['completenessStatus'] === 'need_info' ? 'incoming' : 'outgoing',
                    'severity'  => $r['completenessStatus'] === 'need_info' ? 'warning' : ($r['isRetroactive'] ? 'danger' : 'info'),
                    'title'     => $r['completenessStatus'] === 'need_info'
                        ? "ฝ่าย CC ขอข้อมูลเพิ่ม ({$r['code']})"
                        : "คำขอที่คุณส่ง: {$r['status']} ({$r['code']})",
                    'message'   => "{$r['title']} • กำหนดส่ง {$r['deadlineDate']}",
                    'time'      => $r['lastActivityAt'] ?? $r['requestedAt'] ?? '',
                ];
            } elseif ($r['completenessStatus'] === 'need_info' && $isCcOrAdmin) {
                $notifs[] = [
                    'id'        => 'med-info-in-' . $r['id'],
                    'requestId' => $r['id'],
                    'direction' => 'incoming',
                    'severity'  => 'warning',
                    'title'     => "รอข้อมูลเพิ่มเติม ({$r['code']})",
                    'message'   => "{$r['title']} — ขอข้อมูลครั้งที่ {$r['infoRequestCount']}",
                    'time'      => $r['lastActivityAt'] ?? '',
                ];
            } elseif ($r['approvalStep'] === 1 && ($isHead || $isCcOrAdmin)) {
                $notifs[] = [
                    'id'        => 'med-head-in-' . $r['id'],
                    'requestId' => $r['id'],
                    'direction' => 'incoming',
                    'severity'  => $r['isRetroactive'] ? 'danger' : 'info',
                    'title'     => ($r['isRetroactive'] ? '[ย้อนหลัง] ' : '') . "คำขอใหม่รอตรวจสอบ/อนุมัติ ({$r['code']})",
                    'message'   => "{$r['requesterName']} ({$r['departmentName']}) — {$r['title']}",
                    'time'      => $r['requestedAt'] ?? '',
                ];
            } elseif ($r['approvalStep'] === 2 && $isCcOrAdmin) {
                $notifs[] = [
                    'id'        => 'med-cc-in-' . $r['id'],
                    'requestId' => $r['id'],
                    'direction' => 'incoming',
                    'severity'  => $r['isRetroactive'] ? 'danger' : 'info',
                    'title'     => ($r['isRetroactive'] ? '[ย้อนหลัง] ' : '') . "รอผู้จัดการ CC อนุมัติ ({$r['code']})",
                    'message'   => "{$r['requesterName']} ({$r['departmentName']}) — {$r['title']}",
                    'time'      => $r['headSignedAt'] ?? $r['requestedAt'] ?? '',
                ];
            }
        }

        usort($notifs, fn ($a, $b) => strcmp((string) ($b['time'] ?? ''), (string) ($a['time'] ?? '')));

        return array_slice($notifs, 0, 30);
    }
}

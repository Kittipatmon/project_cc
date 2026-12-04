<?php

namespace App\Services;

use App\Models\MediaRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MediaEmailNotificationService
{
    /**
     * Send branded Kumwell CC Media notification email safely (never throws to break API).
     * Looks up employee email addresses from read-only appkum_user.employees.
     */
    public static function notifyEvent(string $event, MediaRequest $req, array $context = []): void
    {
        try {
            $recipientNames = self::resolveRecipientNames($event, $req, $context);
            $emails = self::lookupEmailsByNames($recipientNames);

            if (empty($emails)) {
                Log::info("[CC Media Email] Event={$event} Code={$req->request_code} — no recipient email found in appkum_user", [
                    'targets' => $recipientNames,
                ]);
                return;
            }

            [$subject, $headline, $bodyLines] = self::composeMessage($event, $req, $context);
            $formUrl = url("/media/requests/{$req->id}/form");
            $html = self::renderHtml($headline, $req, $bodyLines, $formUrl);

            // If mail driver is configured, dispatch cleanly; any SMTP failure is caught and logged
            Mail::html($html, function ($message) use ($emails, $subject) {
                $message->to($emails)->subject($subject);
            });

            Log::info("[CC Media Email] Sent Event={$event} Code={$req->request_code}", ['to' => $emails]);
        } catch (\Throwable $e) {
            Log::warning("[CC Media Email] Skipped/Failed Event={$event} Code={$req->request_code}: " . $e->getMessage());
        }
    }

    private static function resolveRecipientNames(string $event, MediaRequest $req, array $context): array
    {
        $names = [];
        switch ($event) {
            case 'created':
                if ($req->head_approver_name) $names[] = $req->head_approver_name;
                break;
            case 'approved_step2':
                if ($req->requester_name) $names[] = $req->requester_name;
                // Notify Manager CC
                $names = array_merge($names, self::lookupRoleMemberNames('manager_cc'));
                break;
            case 'approved_step3':
            case 'rejected':
            case 'need_info':
            case 'review_updated':
                if ($req->requester_name) $names[] = $req->requester_name;
                break;
            case 'comment_added':
                $actor = trim((string) ($context['actor_name'] ?? ''));
                if ($req->requester_name && $req->requester_name !== $actor) {
                    $names[] = $req->requester_name;
                }
                if ($req->assigned_staff_name && $req->assigned_staff_name !== $actor) {
                    $names[] = $req->assigned_staff_name;
                }
                break;
            case 'confirmed_complete':
                if ($req->assigned_staff_name) $names[] = $req->assigned_staff_name;
                $names = array_merge($names, self::lookupRoleMemberNames('manager_cc'));
                break;
        }
        return array_values(array_unique(array_filter(array_map('trim', $names))));
    }

    private static function lookupRoleMemberNames(string $roleSlug): array
    {
        try {
            $codes = DB::table('cc_role_assignments as a')
                ->join('cc_roles as r', 'r.id', '=', 'a.role_id')
                ->where('r.slug', $roleSlug)
                ->where('a.target_type', 'employee')
                ->pluck('a.target_key')
                ->all();
            if (empty($codes)) return [];
            return DB::connection('userkmlnew')
                ->table('employees')
                ->whereIn('emp_code', $codes)
                ->select(DB::raw("TRIM(CONCAT(COALESCE(first_name,''), ' ', COALESCE(last_name,''))) as full_name"))
                ->pluck('full_name')
                ->filter()
                ->values()
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private static function lookupEmailsByNames(array $fullNames): array
    {
        if (empty($fullNames)) return [];
        try {
            $rows = DB::connection('userkmlnew')
                ->table('employees')
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->select('email', DB::raw("TRIM(CONCAT(COALESCE(first_name,''), ' ', COALESCE(last_name,''))) as full_name"))
                ->get();

            $emails = [];
            foreach ($rows as $row) {
                if (in_array(trim((string) $row->full_name), $fullNames, true) && filter_var($row->email, FILTER_VALIDATE_EMAIL)) {
                    $emails[] = $row->email;
                }
            }
            return array_values(array_unique($emails));
        } catch (\Throwable $e) {
            return [];
        }
    }

    private static function composeMessage(string $event, MediaRequest $req, array $context): array
    {
        $code = $req->request_code;
        $title = $req->title;
        $note = trim((string) ($context['note'] ?? ''));

        return match ($event) {
            'created' => [
                "[Kumwell CC Media] คำขอจัดทำสื่อใหม่ {$code} — รอการอนุมัติขั้นที่ 2",
                "มีคำขอจัดทำสื่อใหม่รอการอนุมัติจากผู้จัดการฝ่าย",
                [
                    "ผู้ร้องขอ: {$req->requester_name} ({$req->department_name})",
                    "ชื่องาน: {$title}",
                    "ประเภทสื่อ: {$req->media_subtype}",
                    $req->is_retroactive ? "หมายเหตุ: คำขอย้อนหลัง (Retroactive)" : "กำหนดส่ง SLA: " . ($req->deadline_date?->toDateString() ?? '—'),
                ],
            ],
            'approved_step2' => [
                "[Kumwell CC Media] {$code} ผ่านการอนุมัติขั้นที่ 2 — รอผู้จัดการฝ่าย CC",
                "ผู้จัดการฝ่ายอนุมัติคำขอจัดทำสื่อเรียบร้อยแล้ว",
                array_filter([
                    "ชื่องาน: {$title}",
                    "ผู้อนุมัติขั้นที่ 2: {$req->head_signer_name}",
                    $note !== '' ? "หมายเหตุ: {$note}" : null,
                ]),
            ],
            'approved_step3' => [
                "[Kumwell CC Media] {$code} อนุมัติครบ 3 ขั้นตอนแล้ว — เริ่มดำเนินงาน",
                "ผู้จัดการฝ่าย CC อนุมัติคำขอจัดทำสื่อเรียบร้อยแล้ว",
                array_filter([
                    "ชื่องาน: {$title}",
                    "ผู้อนุมัติขั้นที่ 3: {$req->manager_cc_signer_name}",
                    "สถานะปัจจุบัน: {$req->status}",
                    $note !== '' ? "หมายเหตุ: {$note}" : null,
                ]),
            ],
            'rejected' => [
                "[Kumwell CC Media] {$code} ไม่ได้รับการอนุมัติ",
                "คำขอจัดทำสื่อไม่ได้รับการอนุมัติ",
                array_filter([
                    "ชื่องาน: {$title}",
                    $note !== '' ? "เหตุผล: {$note}" : null,
                ]),
            ],
            'need_info' => [
                "[Kumwell CC Media] {$code} ฝ่าย CC ขอข้อมูลเพิ่มเติม (ครั้งที่ {$req->info_request_count})",
                "ฝ่ายสื่อสารองค์กรขอข้อมูลเพิ่มเติมสำหรับคำขอของคุณ",
                array_filter([
                    "ชื่องาน: {$title}",
                    $note !== '' ? "ข้อความจากฝ่าย CC: {$note}" : null,
                ]),
            ],
            'comment_added' => [
                "[Kumwell CC Media] มีข้อความใหม่ในคำขอ {$code}",
                "มีการตอบกลับข้อความในคำขอจัดทำสื่อ",
                array_filter([
                    "ชื่องาน: {$title}",
                    "ผู้ส่งข้อความ: " . ($context['actor_name'] ?? 'ผู้ใช้งาน'),
                    $note !== '' ? "ข้อความ: {$note}" : null,
                ]),
            ],
            'confirmed_complete' => [
                "[Kumwell CC Media] {$code} ผู้ร้องขอยืนยันรับงานเสร็จสิ้นแล้ว",
                "ผู้ร้องขอตรวจรับงานและปิดงานเสร็จสิ้น",
                array_filter([
                    "ชื่องาน: {$title}",
                    "ผู้ร้องขอ: {$req->requester_name}",
                    $req->satisfaction_rating ? "คะแนนความพึงพอใจ: {$req->satisfaction_rating} / 5 ดาว" : null,
                ]),
            ],
            default => [
                "[Kumwell CC Media] อัปเดตสถานะคำขอ {$code}",
                "มีการอัปเดตสถานะคำขอจัดทำสื่อ",
                [
                    "ชื่องาน: {$title}",
                    "สถานะปัจจุบัน: {$req->status}",
                ],
            ],
        };
    }

    private static function renderHtml(string $headline, MediaRequest $req, array $lines, string $formUrl): string
    {
        $itemsHtml = '';
        foreach ($lines as $line) {
            $safe = htmlspecialchars((string) $line, ENT_QUOTES, 'UTF-8');
            $itemsHtml .= "<li style=\"margin-bottom:6px;color:#334155;\">{$safe}</li>";
        }
        $safeHeadline = htmlspecialchars($headline, ENT_QUOTES, 'UTF-8');
        $safeCode = htmlspecialchars($req->request_code, ENT_QUOTES, 'UTF-8');
        $safeUrl = htmlspecialchars($formUrl, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<div style="font-family:'Segoe UI',Tahoma,sans-serif;background:#F8F9FC;padding:24px;">
  <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e2e8f0;">
    <div style="background:linear-gradient(90deg,#0B3D8D,#072457);padding:20px 24px;color:#ffffff;">
      <div style="font-size:12px;color:#FFB800;font-weight:700;letter-spacing:0.5px;">KUMWELL CC MEDIA REQUEST • {$safeCode}</div>
      <div style="font-size:18px;font-weight:700;margin-top:4px;">{$safeHeadline}</div>
    </div>
    <div style="padding:24px;font-size:14px;line-height:1.6;">
      <ul style="padding-left:18px;margin:0 0 20px 0;">{$itemsHtml}</ul>
      <a href="{$safeUrl}" style="display:inline-block;background:#0B3D8D;color:#ffffff;text-decoration:none;font-weight:700;padding:10px 20px;border-radius:8px;font-size:13px;">เปิดดูรายละเอียดคำขอในระบบ →</a>
    </div>
    <div style="background:#f8fafc;padding:12px 24px;font-size:11px;color:#94a3b8;border-top:1px solid #e2e8f0;">
      ข้อความอัตโนมัติจากระบบ Kumwell CC Digital Systems
    </div>
  </div>
</div>
HTML;
    }
}

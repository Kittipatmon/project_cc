<?php

namespace Database\Seeders;

use App\Models\MediaRequest;
use App\Models\MediaRequestComment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MediaRequestSeeder extends Seeder
{
    public function run(): void
    {
        if (MediaRequest::count() > 0) {
            return;
        }

        $now = Carbon::now('Asia/Bangkok');

        $r1 = MediaRequest::create([
            'request_code' => 'MED-2026-001',
            'media_type' => 'graphic',
            'media_subtype' => 'สื่อออนไลน์ (Social / Banner)',
            'title' => 'Artwork ประชาสัมพันธ์งานสัมมนา ระบบป้องกันฟ้าผ่าอัจฉริยะ 2026',
            'purpose' => 'ประชาสัมพันธ์เชิญชวนลูกค้าและวิศวกรลงทะเบียนเข้าร่วมงานสัมมนา',
            'urgency' => 'ปกติ',
            'channels' => ['Facebook', 'LINE OA', 'Website'],
            'dimensions' => '1080 × 1080 px (1:1) และ 1920 × 1080 px (16:9)',
            'headline' => 'KUMWELL SMART LIGHTNING SEMINAR 2026',
            'sub_headline' => 'ยกระดับมาตรฐานความปลอดภัยด้วยระบบตรวจจับฟ้าผ่าอัจฉริยะ',
            'detail' => 'ระบุวันเวลา 18 ธ.ค. 2569 เวลา 09.00 - 16.00 น. ณ โรงแรมแกรนด์ เซนเตอร์ พอยต์ พร้อม QR Code ลงทะเบียน',
            'note' => 'ใช้โทนสี Kumwell Navy & Gold ตาม CI บริษัท',
            'requester_name' => 'สมชาย ใจดี',
            'requester_nickname' => 'ชาย',
            'department_name' => 'ฝ่ายการตลาด',
            'head_approver_name' => 'เกรียงไกร วัฒนา',
            'assigned_staff_name' => 'ภัทราภรณ์ พรสี่',
            'sla_days' => 7,
            'revision_count' => 0,
            'extra_days' => 0,
            'deadline_date' => $now->copy()->addWeekdays(7)->toDateString(),
            'requested_at' => $now->copy()->subDays(2),
            'last_activity_at' => $now->copy()->subHours(5),
            'completeness_status' => 'complete',
            'info_request_count' => 0,
            'status' => 'กำลังดำเนินงาน',
            'approval_step' => 3,
            'head_signer_name' => 'เกรียงไกร วัฒนา',
            'head_signed_at' => $now->copy()->subDay(),
            'head_note' => 'อนุมัติตามแผนการตลาด Q4',
            'manager_cc_signer_name' => 'ชญานิศ ติณเวส',
            'manager_cc_signed_at' => $now->copy()->subHours(8),
            'manager_cc_note' => 'ข้อมูลครบถ้วน มอบหมายทีมกราฟิกดำเนินการตาม SLA',
        ]);

        MediaRequestComment::create([
            'media_request_id' => $r1->id,
            'author_name' => 'ภัทราภรณ์ พรสี่',
            'author_role' => 'เจ้าหน้าที่ฝ่าย CC',
            'comment_type' => 'status_update',
            'message' => 'ตรวจสอบบรีฟครบถ้วนแล้ว กำลังจัดทำ Draft แรกเพื่อส่งตรวจครับ',
        ]);

        $r2 = MediaRequest::create([
            'request_code' => 'MED-2026-002',
            'media_type' => 'video',
            'media_subtype' => 'วิดีโอโปรโมตสินค้า / บริการ',
            'title' => 'วิดีโอแนะนำผลิตภัณฑ์ Grounding System รุ่นใหม่ (ความยาว 60 วินาที)',
            'purpose' => 'เปิดแสดงในบูธงานวิศวกรรมไฟฟ้าและโพสต์บน YouTube / Facebook',
            'urgency' => 'ปกติ',
            'channels' => ['YouTube', 'Facebook', 'จอ LED ออกบูธ'],
            'dimensions' => '1920 × 1080 px (Full HD 16:9)',
            'headline' => 'Kumwell Grounding Innovation 2026',
            'sub_headline' => 'มั่นใจทุกมาตรฐานความปลอดภัยระบบต่อลงดิน',
            'detail' => 'ถ่ายทำผลิตภัณฑ์จริงพร้อม Motion Graphic อธิบายคุณสมบัติหลัก 3 จุด และเสียงบรรยายภาษาไทย',
            'note' => 'รอไฟล์สเปกทางเทคนิคเพิ่มเติมจากทีมวิศวกรรม',
            'requester_name' => 'วิชัย ก้าวหน้า',
            'requester_nickname' => 'ชัย',
            'department_name' => 'ฝ่ายขายโครงการ (Project Sales)',
            'head_approver_name' => 'เกรียงไกร วัฒนา',
            'assigned_staff_name' => 'ภัทราภรณ์ พรสี่',
            'sla_days' => 14,
            'revision_count' => 0,
            'extra_days' => 0,
            'deadline_date' => $now->copy()->addWeekdays(14)->toDateString(),
            'requested_at' => $now->copy()->subDay(),
            'last_activity_at' => $now->copy()->subHours(3),
            'completeness_status' => 'need_info',
            'info_request_count' => 1,
            'status' => 'ข้อมูลไม่ครบ',
            'approval_step' => 2,
            'head_signer_name' => 'เกรียงไกร วัฒนา',
            'head_signed_at' => $now->copy()->subHours(12),
            'head_note' => 'เห็นชอบให้จัดทำเพื่อใช้ในงานแสดงสินค้า',
        ]);

        MediaRequestComment::create([
            'media_request_id' => $r2->id,
            'author_name' => 'ภัทราภรณ์ พรสี่',
            'author_role' => 'เจ้าหน้าที่ฝ่าย CC',
            'comment_type' => 'request_info',
            'message' => 'ขอข้อมูลเพิ่มเติมครั้งที่ 1: รบกวนแนบไฟล์ Script คำบรรยาย และตารางสเปกผลิตภัณฑ์ที่ต้องการเน้นในวิดีโอครับ',
        ]);

        MediaRequest::create([
            'request_code' => 'MED-2026-003',
            'media_type' => 'photo',
            'media_subtype' => 'ถ่ายภาพอีเวนต์ / กิจกรรมองค์กร',
            'title' => 'ถ่ายภาพพิธีลงนามความร่วมมือ MOU โครงการ Smart Lightning',
            'purpose' => 'ใช้ประกอบข่าวประชาสัมพันธ์องค์กรและรายงานประจำปี',
            'urgency' => 'ปกติ',
            'channels' => ['ข่าว PR ภายใน', 'Facebook', 'Annual Report'],
            'dimensions' => 'High-Res JPG (แนวนอน & แนวตั้ง)',
            'headline' => 'พิธีลงนามความร่วมมือ MOU Kumwell 2026',
            'sub_headline' => 'ห้องประชุมใหญ่ ชั้น 5 สำนักงานใหญ่',
            'detail' => 'ต้องการช่างภาพนิ่ง 1 ท่าน เก็บภาพบรรยากาศ การลงนาม และภาพหมู่ผู้บริหาร เวลา 10.00 - 12.00 น.',
            'note' => 'ขอส่งภาพไฮไลต์ 5 ภาพภายในเย็นวันงานเพื่อโพสต์ข่าวด่วน',
            'requester_name' => 'กิตติพัฒน์ มานุช',
            'requester_nickname' => 'กิต',
            'department_name' => 'Human Assets Management',
            'head_approver_name' => 'วิวัฒน์นลัก ศิริพรชัย',
            'sla_days' => 5,
            'revision_count' => 0,
            'extra_days' => 0,
            'deadline_date' => $now->copy()->addWeekdays(5)->toDateString(),
            'requested_at' => $now->copy()->subHours(4),
            'last_activity_at' => $now->copy()->subHours(4),
            'completeness_status' => 'pending',
            'info_request_count' => 0,
            'status' => 'รอยืนยันข้อมูล',
            'approval_step' => 1,
        ]);
    }
}

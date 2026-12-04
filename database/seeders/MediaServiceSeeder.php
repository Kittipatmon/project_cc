<?php

namespace Database\Seeders;

use App\Models\MediaService;
use Illuminate\Database\Seeder;

class MediaServiceSeeder extends Seeder
{
    public function run(): void
    {
        if (MediaService::count() > 0) {
            return;
        }

        $defaults = [
            ['media_type' => 'graphic', 'category_label' => 'งานกราฟิก', 'subtype' => 'สื่อออนไลน์ (Social / Banner)', 'icon' => 'fa-share-nodes', 'sla_days' => 7, 'revision_days' => 3, 'revision_note' => 'แก้ไข +3 วันทำการ', 'description' => 'ภาพโพสต์ Facebook, LINE OA, Banner เว็บไซต์ และ Infographic ประชาสัมพันธ์', 'sort_order' => 1],
            ['media_type' => 'graphic', 'category_label' => 'งานกราฟิก', 'subtype' => 'สื่อสิ่งพิมพ์ (Brochure / Roll-up)', 'icon' => 'fa-print', 'sla_days' => 7, 'revision_days' => 3, 'revision_note' => 'แก้ไข +3 วันทำการ', 'description' => 'โบรชัวร์ แคตตาล็อก ป้าย Roll-up แบ็กดรอปออกบูธ และโปสเตอร์องค์กร', 'sort_order' => 2],
            ['media_type' => 'graphic', 'category_label' => 'งานกราฟิก', 'subtype' => 'สื่อนำเสนอ / ประกาศภายใน', 'icon' => 'fa-display', 'sla_days' => 7, 'revision_days' => 3, 'revision_note' => 'แก้ไข +3 วันทำการ', 'description' => 'Template นำเสนอผู้บริหาร สื่อประกาศภายในองค์กร และป้ายกิจกรรม', 'sort_order' => 3],
            ['media_type' => 'video', 'category_label' => 'งานวิดีโอ', 'subtype' => 'วิดีโอโปรโมตสินค้า / บริการ', 'icon' => 'fa-film', 'sla_days' => 14, 'revision_days' => 5, 'revision_note' => 'แก้ไข +5 วันทำการ', 'description' => 'วิดีโอแนะนำผลิตภัณฑ์ Motion Graphic และคลิปสั้นสำหรับโซเชียลมีเดีย', 'sort_order' => 4],
            ['media_type' => 'video', 'category_label' => 'งานวิดีโอ', 'subtype' => 'วิดีโอสัมภาษณ์ / ผู้บริหาร', 'icon' => 'fa-microphone-lines', 'sla_days' => 14, 'revision_days' => 5, 'revision_note' => 'แก้ไข +5 วันทำการ', 'description' => 'ถ่ายทำและตัดต่อบทสัมภาษณ์ผู้บริหาร ทีมวิศวกร หรือรีวิวจากลูกค้า', 'sort_order' => 5],
            ['media_type' => 'video', 'category_label' => 'งานวิดีโอ', 'subtype' => 'วิดีโอบันทึกงานอีเวนต์ / Highlight', 'icon' => 'fa-video', 'sla_days' => 14, 'revision_days' => 5, 'revision_note' => 'แก้ไข +5 วันทำการ', 'description' => 'เก็บภาพวิดีโอบรรยากาศงานสัมมนา งานออกบูธ และตัดต่อ Highlight สรุปงาน', 'sort_order' => 6],
            ['media_type' => 'photo', 'category_label' => 'งานถ่ายภาพ', 'subtype' => 'ถ่ายภาพอีเวนต์ / กิจกรรมองค์กร', 'icon' => 'fa-camera', 'sla_days' => 5, 'revision_days' => 0, 'revision_note' => 'ส่งภาพไฮไลต์เร็วสุด', 'description' => 'บันทึกภาพพิธีเปิด งานสัมมนา MOU และกิจกรรมภายใน–ภายนอกองค์กร', 'sort_order' => 7],
            ['media_type' => 'photo', 'category_label' => 'งานถ่ายภาพ', 'subtype' => 'ถ่ายภาพสินค้า / ผลิตภัณฑ์', 'icon' => 'fa-box-open', 'sla_days' => 5, 'revision_days' => 0, 'revision_note' => 'ปรับแต่งสีและรีทัช', 'description' => 'ถ่ายภาพอุปกรณ์และผลิตภัณฑ์ Kumwell สำหรับแคตตาล็อกและเว็บไซต์', 'sort_order' => 8],
            ['media_type' => 'photo', 'category_label' => 'งานถ่ายภาพ', 'subtype' => 'ถ่ายภาพบุคคล / ผู้บริหาร', 'icon' => 'fa-user-tie', 'sla_days' => 5, 'revision_days' => 0, 'revision_note' => 'ปรับแต่งพร้อมใช้งาน', 'description' => 'ถ่ายภาพโปรไฟล์ผู้บริหาร พนักงาน และภาพหมู่ทีมงานตามมาตรฐาน CI', 'sort_order' => 9],
        ];

        foreach ($defaults as $row) {
            MediaService::create($row);
        }
    }
}

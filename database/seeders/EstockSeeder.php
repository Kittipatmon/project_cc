<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EstockItem;
use App\Models\EstockRequest;
use App\Models\EstockRequestItem;
use App\Models\EstockStockLog;

class EstockSeeder extends Seeder
{
    public function run(): void
    {
        if (EstockItem::count() > 0) {
            return;
        }

        $items = [
            [
                'code' => 'KW-PR-001',
                'name' => 'โบรชัวร์ระบบป้องกันฟ้าผ่า Kumwell 2026',
                'category' => 'สื่อสิ่งพิมพ์',
                'description' => 'ขนาด A4 พับ 3 ตอน พิมพ์ 4 สี เคลือบด้าน สเปกมาตรฐานสากล',
                'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=150&auto=format&fit=crop&q=80',
                'unit' => 'ชุด',
                'unit_cost' => 15.00,
                'stock' => 350,
                'expiry_date' => '2026-12-31',
                'created_at' => '2026-10-01 09:00:00',
            ],
            [
                'code' => 'KW-PR-OLD',
                'name' => 'โบรชัวร์ผลิตภัณฑ์ฉบับเก่า 2023 (ยกเลิก)',
                'category' => 'สื่อสิ่งพิมพ์',
                'description' => 'เวอร์ชันเก่าที่ยกเลิกการแจกแล้ว ห้ามนำไปแจกลูกค้า',
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=150&auto=format&fit=crop&q=80',
                'unit' => 'ชุด',
                'unit_cost' => 12.00,
                'stock' => 80,
                'expiry_date' => '2024-12-31',
                'created_at' => '2023-01-15 10:30:00',
            ],
            [
                'code' => 'KW-PR-002',
                'name' => 'แคตตาล็อกระบบต่อลงดิน Grounding 2026',
                'category' => 'สื่อสิ่งพิมพ์',
                'description' => 'เล่มแคตตาล็อกรวมกราวด์ร็อด ข้อต่อ สายทองแดง และสารปรับปรุงดิน 64 หน้า',
                'image' => 'https://images.unsplash.com/photo-1544716278-e513176f20b5?w=150&auto=format&fit=crop&q=80',
                'unit' => 'เล่ม',
                'unit_cost' => 85.00,
                'stock' => 200,
                'expiry_date' => '2026-12-31',
                'created_at' => '2026-10-10 14:20:00',
            ],
            [
                'code' => 'KW-SV-001',
                'name' => 'ปากกาโลหะพรีเมียม สลักโลโก้ Kumwell',
                'category' => 'ของที่ระลึก',
                'description' => 'ปากกาหมึกซึมสีน้ำเงิน กล่องกำมะหยี่สีน้ำเงินเข้ม',
                'image' => 'https://images.unsplash.com/photo-1583485088034-697b5bc54ccd?w=150&auto=format&fit=crop&q=80',
                'unit' => 'ด้าม',
                'unit_cost' => 120.00,
                'stock' => 150,
                'expiry_date' => null,
                'created_at' => '2026-11-01 11:00:00',
            ],
            [
                'code' => 'KW-SV-002',
                'name' => 'สมุดโน้ตปกหนัง Kumwell พร้อมช่องใส่การ์ด',
                'category' => 'ของที่ระลึก',
                'description' => 'สมุดบันทึกขนาด A5 กระดาษถนอมสายตา 100 แผ่น',
                'image' => 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?w=150&auto=format&fit=crop&q=80',
                'unit' => 'เล่ม',
                'unit_cost' => 180.00,
                'stock' => 120,
                'expiry_date' => null,
                'created_at' => '2026-11-05 13:40:00',
            ],
            [
                'code' => 'KW-OF-001',
                'name' => 'ซองจดหมายตราสัญลักษณ์ Kumwell มาตรฐาน',
                'category' => 'เอกสารสำนักงาน',
                'description' => 'ซองขาวเบอร์ 9/100 พิมพ์ตรา Kumwell สีน้ำเงิน-ทอง',
                'image' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=150&auto=format&fit=crop&q=80',
                'unit' => 'ซอง',
                'unit_cost' => 3.50,
                'stock' => 1500,
                'expiry_date' => null,
                'created_at' => '2026-09-15 08:30:00',
            ],
            [
                'code' => 'KW-OF-002',
                'name' => 'แฟ้มเอกสารบริษัท Kumwell Corporation',
                'category' => 'เอกสารสำนักงาน',
                'description' => 'แฟ้มกระดาษอาร์ตการ์ดพิมพ์ลายองค์กร มีช่องเสียบนามบัตร',
                'image' => 'https://images.unsplash.com/photo-1586075010923-2dd4570fb338?w=150&auto=format&fit=crop&q=80',
                'unit' => 'เล่ม',
                'unit_cost' => 25.00,
                'stock' => 600,
                'expiry_date' => null,
                'created_at' => '2026-09-20 10:15:00',
            ],
            [
                'code' => 'KW-EQ-001',
                'name' => 'Roll-up ขาตั้งอลูมิเนียม Kumwell (85x200cm)',
                'category' => 'อุปกรณ์ออกบูธ',
                'description' => 'ป้ายโรลอัปโครงสร้างอลูมิเนียมหนาพิเศษ พร้อมกระเป๋าพกพา',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=150&auto=format&fit=crop&q=80',
                'unit' => 'ชุด',
                'unit_cost' => 1450.00,
                'stock' => 5,
                'expiry_date' => null,
                'created_at' => '2026-08-01 09:00:00',
            ],
            [
                'code' => 'KW-EQ-002',
                'name' => 'Backdrop ผ้าตึงจัดนิทรรศการ Kumwell (3x2.3m)',
                'category' => 'อุปกรณ์ออกบูธ',
                'description' => 'ฉากหลังโครงสปริงพับเก็บได้ พร้อมผ้าพิมพ์ลายองค์กร',
                'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=150&auto=format&fit=crop&q=80',
                'unit' => 'ชุด',
                'unit_cost' => 8900.00,
                'stock' => 2,
                'expiry_date' => null,
                'created_at' => '2026-08-01 09:00:00',
            ],
        ];

        $createdItems = [];
        foreach ($items as $data) {
            $createdItems[$data['code']] = EstockItem::create($data);
        }

        // Seed 2 initial requests
        $req1 = EstockRequest::create([
            'code' => 'REQ-2026-001',
            'department' => 'ฝ่ายการตลาด',
            'requester_name' => 'สมชาย ใจดี',
            'needed_date' => '2026-12-05',
            'reason' => 'งานออกบูธนิทรรศการวิศวกรรมไฟฟ้า ประจำปี 2026',
            'status' => 'อนุมัติเรียบร้อย',
            'approval_step' => 4,
            'head_signer_name' => 'หัวหน้าฝ่ายการตลาด',
            'head_note' => 'อนุมัติสำหรับงานออกบูธประจำปี',
            'head_signed_at' => '2026-11-28 14:10:00',
            'admin_cc_signer_name' => 'Admin ฝ่าย CC',
            'admin_cc_note' => 'จัดเตรียมโบรชัวร์และปากกาเรียบร้อย',
            'admin_cc_signed_at' => '2026-11-28 16:00:00',
            'manager_cc_signer_name' => 'ผู้จัดการฝ่าย CC',
            'manager_cc_note' => 'อนุมัติตัดสต็อกเรียบร้อย',
            'manager_cc_signed_at' => '2026-11-29 10:00:22',
            'requested_at' => '2026-11-28 09:30:15',
            'approved_at' => '2026-11-28 14:10:00',
            'stock_cut_at' => '2026-11-29 10:00:22',
        ]);
        EstockRequestItem::create([
            'request_id' => $req1->id,
            'item_id' => $createdItems['KW-PR-001']->id,
            'item_name' => $createdItems['KW-PR-001']->name,
            'unit' => 'ชุด',
            'qty' => 50,
            'unit_cost' => 15.00,
        ]);
        EstockRequestItem::create([
            'request_id' => $req1->id,
            'item_id' => $createdItems['KW-SV-001']->id,
            'item_name' => $createdItems['KW-SV-001']->name,
            'unit' => 'ด้าม',
            'qty' => 10,
            'unit_cost' => 120.00,
        ]);

        $req2 = EstockRequest::create([
            'code' => 'REQ-2026-002',
            'department' => 'ฝ่ายขายโครงการ (Project Sales)',
            'requester_name' => 'วิชัย ก้าวหน้า',
            'needed_date' => '2026-12-08',
            'reason' => 'นำเสนอโครงการระบบป้องกันฟ้าผ่าท่าอากาศยาน',
            'status' => 'รอหัวหน้าอนุมัติ',
            'requested_at' => '2026-11-30 08:45:00',
        ]);
        EstockRequestItem::create([
            'request_id' => $req2->id,
            'item_id' => $createdItems['KW-PR-002']->id,
            'item_name' => $createdItems['KW-PR-002']->name,
            'unit' => 'เล่ม',
            'qty' => 20,
            'unit_cost' => 85.00,
        ]);
        EstockRequestItem::create([
            'request_id' => $req2->id,
            'item_id' => $createdItems['KW-OF-002']->id,
            'item_name' => $createdItems['KW-OF-002']->name,
            'unit' => 'เล่ม',
            'qty' => 25,
            'unit_cost' => 25.00,
        ]);

        // Seed 3 initial stock movement logs
        EstockStockLog::create([
            'item_id' => $createdItems['KW-PR-001']->id,
            'item_name' => $createdItems['KW-PR-001']->name,
            'type' => 'OUT',
            'qty' => 50,
            'unit' => 'ชุด',
            'balance_after' => 350,
            'note' => 'ตัดสต็อกตามใบเบิก REQ-2026-001 (ฝ่ายการตลาด)',
            'recorded_by' => 'ระบบอัตโนมัติ',
            'recorded_at' => '2026-11-29 10:00:22',
        ]);
        EstockStockLog::create([
            'item_id' => $createdItems['KW-SV-001']->id,
            'item_name' => $createdItems['KW-SV-001']->name,
            'type' => 'OUT',
            'qty' => 10,
            'unit' => 'ด้าม',
            'balance_after' => 150,
            'note' => 'ตัดสต็อกตามใบเบิก REQ-2026-001 (ฝ่ายการตลาด)',
            'recorded_by' => 'ระบบอัตโนมัติ',
            'recorded_at' => '2026-11-29 10:00:22',
        ]);
        EstockStockLog::create([
            'item_id' => $createdItems['KW-SV-001']->id,
            'item_name' => $createdItems['KW-SV-001']->name,
            'type' => 'IN',
            'qty' => 160,
            'unit' => 'ด้าม',
            'balance_after' => 160,
            'note' => 'รับของล็อตใหม่จากผู้ผลิต',
            'recorded_by' => 'Admin CC',
            'recorded_at' => '2026-11-01 11:00:00',
        ]);
    }
}

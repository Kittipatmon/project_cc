<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CcRole;
use App\Models\CcRoleAssignment;

class CcRbacSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'slug' => 'super_admin',
                'name' => 'ผู้ดูแลระบบ (System Admin)',
                'description' => 'สิทธิ์สูงสุด เข้าถึงและตั้งค่าทุกส่วนของระบบ Kumwell CC',
                'permissions' => [
                    'manage_stock',
                    'view_budget',
                    'export_report',
                    'manage_permissions',
                    'sign_step2',
                    'sign_step3',
                    'sign_step4',
                    'sign_return',
                    'view_all_requests',
                ],
                'is_system' => true,
            ],
            [
                'slug' => 'cc_manager',
                'name' => 'ผู้จัดการฝ่าย CC (Manager CC)',
                'description' => 'อนุมัติขั้นสุดท้ายและตัดสต็อก (ขั้น 4), ดูงบประมาณ, ออกรายงาน และตั้งค่าสิทธิ์',
                'permissions' => [
                    'manage_stock',
                    'view_budget',
                    'export_report',
                    'manage_permissions',
                    'sign_step2',
                    'sign_step3',
                    'sign_step4',
                    'sign_return',
                    'view_all_requests',
                ],
                'is_system' => true,
            ],
            [
                'slug' => 'cc_admin',
                'name' => 'เจ้าหน้าที่ฝ่าย CC (Admin CC)',
                'description' => 'จัดการสต็อกวัสดุ, ลงนามจัดเตรียมของ (ขั้น 3), เซ็นรับคืนอุปกรณ์บูธ และออกรายงาน',
                'permissions' => [
                    'manage_stock',
                    'view_budget',
                    'export_report',
                    'sign_step3',
                    'sign_return',
                    'view_all_requests',
                ],
                'is_system' => true,
            ],
            [
                'slug' => 'dept_head',
                'name' => 'หัวหน้าฝ่าย / ผู้อนุมัติ (Dept Head)',
                'description' => 'ลงนามอนุมัติคำขอเบิกของฝ่ายตนเอง (ขั้น 2) และออกรายงานสรุป',
                'permissions' => [
                    'export_report',
                    'sign_step2',
                ],
                'is_system' => true,
            ],
            [
                'slug' => 'requester',
                'name' => 'พนักงานทั่วไป (Requester)',
                'description' => 'เลือกดูแคตตาล็อก ส่งคำขอเบิกวัสดุ และติดตามสถานะคำขอของตนเอง/ฝ่าย',
                'permissions' => [],
                'is_system' => true,
            ],
        ];

        $roleMap = [];
        foreach ($roles as $data) {
            $role = CcRole::updateOrCreate(['slug' => $data['slug']], $data);
            $roleMap[$role->slug] = $role->id;
        }

        // Default initial assignments in appkum_cc (separated from appkum_user)
        $assignments = [
            [
                'target_type' => 'employee',
                'target_key' => 'SYS-001',
                'target_label' => 'System Administrator (SYS-001)',
                'role_id' => $roleMap['super_admin'],
                'assigned_by' => 'System Initial Setup',
            ],
            [
                'target_type' => 'employee',
                'target_key' => '11668',
                'target_label' => 'กิตติพัฒน์ มานุช (11668)',
                'role_id' => $roleMap['super_admin'],
                'assigned_by' => 'System Initial Setup',
            ],
            [
                'target_type' => 'employee',
                'target_key' => '11673',
                'target_label' => 'ชญานิศ ติณเวส (11673)',
                'role_id' => $roleMap['cc_manager'],
                'assigned_by' => 'System Initial Setup',
            ],
            [
                'target_type' => 'employee',
                'target_key' => '11626',
                'target_label' => 'ภัทราภรณ์ พรสี่ (11626)',
                'role_id' => $roleMap['cc_admin'],
                'assigned_by' => 'System Initial Setup',
            ],
            [
                'target_type' => 'department',
                'target_key' => '5',
                'target_label' => 'Corporate Communication',
                'role_id' => $roleMap['cc_admin'],
                'assigned_by' => 'System Initial Setup',
            ],
        ];

        foreach ($assignments as $a) {
            CcRoleAssignment::updateOrCreate(
                ['target_type' => $a['target_type'], 'target_key' => $a['target_key']],
                $a
            );
        }
    }
}

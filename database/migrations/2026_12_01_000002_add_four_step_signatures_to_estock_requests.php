<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('estock_requests', function (Blueprint $table) {
            $table->unsignedTinyInteger('approval_step')->default(1)->after('status');

            // Step 2: หัวหน้าผู้ขอเบิก
            $table->string('head_signer_name', 150)->nullable()->after('requester_signature');
            $table->text('head_note')->nullable()->after('head_signer_name');
            $table->longText('head_signature')->nullable()->after('head_note');
            $table->timestamp('head_signed_at')->nullable()->after('head_signature');

            // Step 3: Admin ฝ่าย CC
            $table->string('admin_cc_signer_name', 150)->nullable()->after('head_signed_at');
            $table->text('admin_cc_note')->nullable()->after('admin_cc_signer_name');
            $table->longText('admin_cc_signature')->nullable()->after('admin_cc_note');
            $table->timestamp('admin_cc_signed_at')->nullable()->after('admin_cc_signature');

            // Step 4: ผู้จัดการฝ่าย CC (ขั้นสุดท้าย -> ตัดสต็อก)
            $table->string('manager_cc_signer_name', 150)->nullable()->after('admin_cc_signed_at');
            $table->text('manager_cc_note')->nullable()->after('manager_cc_signer_name');
            $table->longText('manager_cc_signature')->nullable()->after('manager_cc_note');
            $table->timestamp('manager_cc_signed_at')->nullable()->after('manager_cc_signature');
        });

        // Normalize any already-completed seeded requests to approval_step = 4 and status = 'อนุมัติเรียบร้อย'
        DB::table('estock_requests')
            ->where('status', 'ตัดสต็อกแล้ว')
            ->update([
                'status' => 'อนุมัติเรียบร้อย',
                'approval_step' => 4,
                'head_signer_name' => 'หัวหน้าฝ่ายการตลาด',
                'head_note' => 'อนุมัติสำหรับงานออกบูธประจำปี',
                'head_signed_at' => DB::raw('approved_at'),
                'admin_cc_signer_name' => 'Admin ฝ่าย CC',
                'admin_cc_note' => 'จัดเตรียมโบรชัวร์และปากกาเรียบร้อย',
                'admin_cc_signed_at' => DB::raw('approved_at'),
                'manager_cc_signer_name' => 'ผู้จัดการฝ่าย CC',
                'manager_cc_note' => 'อนุมัติตัดสต็อกเรียบร้อย',
                'manager_cc_signed_at' => DB::raw('stock_cut_at'),
            ]);
    }

    public function down(): void
    {
        Schema::table('estock_requests', function (Blueprint $table) {
            $table->dropColumn([
                'approval_step',
                'head_signer_name', 'head_note', 'head_signature', 'head_signed_at',
                'admin_cc_signer_name', 'admin_cc_note', 'admin_cc_signature', 'admin_cc_signed_at',
                'manager_cc_signer_name', 'manager_cc_note', 'manager_cc_signature', 'manager_cc_signed_at',
            ]);
        });
    }
};

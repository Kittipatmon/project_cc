<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cc_rbac_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action', 30); // assign, update, revoke, role_permissions
            $table->string('target_type', 20); // employee, department, role
            $table->string('target_label', 200);
            $table->string('old_value', 255)->nullable();
            $table->string('new_value', 255)->nullable();
            $table->string('actor_name', 150);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['action', 'created_at']);
        });

        // Backfill initial assignment history from existing cc_role_assignments (without any emp_code)
        $existing = DB::table('cc_role_assignments as a')
            ->leftJoin('cc_roles as r', 'r.id', '=', 'a.role_id')
            ->select('a.target_type', 'a.target_label', 'a.assigned_by', 'a.created_at', 'r.name as role_name')
            ->orderBy('a.created_at')
            ->get();

        foreach ($existing as $row) {
            $cleanLabel = trim(preg_replace('/\s*\([^)]+\)\s*$/u', '', (string) $row->target_label));
            $cleanActor = trim(preg_replace('/\s*\([^)]+\)\s*$/u', '', (string) ($row->assigned_by ?: 'System Initial Setup')));
            DB::table('cc_rbac_logs')->insert([
                'action'       => 'assign',
                'target_type'  => $row->target_type,
                'target_label' => $cleanLabel,
                'old_value'    => null,
                'new_value'    => $row->role_name ?? '—',
                'actor_name'   => $cleanActor,
                'note'         => 'บันทึกจากการตั้งค่าสิทธิ์เริ่มต้น',
                'created_at'   => $row->created_at ?? now(),
                'updated_at'   => $row->created_at ?? now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cc_rbac_logs');
    }
};

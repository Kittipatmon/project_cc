<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cc_user_signatures')) {
            Schema::create('cc_user_signatures', function (Blueprint $table) {
                $table->id();
                $table->string('emp_code', 60)->unique();
                $table->string('employee_name', 160);
                $table->string('signature_type', 20)->default('draw'); // 'upload' | 'draw'
                $table->longText('signature_data');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('cc_role_assignments') && !Schema::hasColumn('cc_role_assignments', 'assigned_signature')) {
            Schema::table('cc_role_assignments', function (Blueprint $table) {
                $table->longText('assigned_signature')->nullable()->after('assigned_by');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('cc_role_assignments') && Schema::hasColumn('cc_role_assignments', 'assigned_signature')) {
            Schema::table('cc_role_assignments', function (Blueprint $table) {
                $table->dropColumn('assigned_signature');
            });
        }
        Schema::dropIfExists('cc_user_signatures');
    }
};

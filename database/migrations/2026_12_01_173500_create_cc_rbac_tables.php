<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cc_roles')) {
            Schema::create('cc_roles', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 50)->unique();
                $table->string('name', 120);
                $table->string('description', 255)->nullable();
                $table->json('permissions');
                $table->boolean('is_system')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cc_role_assignments')) {
            Schema::create('cc_role_assignments', function (Blueprint $table) {
                $table->id();
                $table->enum('target_type', ['employee', 'department']);
                $table->string('target_key', 60); // emp_code for employee, dept_id for department
                $table->string('target_label', 200);
                $table->foreignId('role_id')->constrained('cc_roles')->cascadeOnDelete();
                $table->string('assigned_by', 150)->nullable();
                $table->timestamps();

                $table->unique(['target_type', 'target_key']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cc_role_assignments');
        Schema::dropIfExists('cc_roles');
    }
};

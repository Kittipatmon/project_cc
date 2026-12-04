<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code', 32)->unique();
            $table->string('media_type', 20); // graphic, video, photo
            $table->string('media_subtype', 80); // สื่อสิ่งพิมพ์, สื่อออนไลน์, โปรโมต, สัมภาษณ์, อีเวนต์, สินค้า, บุคคล
            $table->string('title', 200);
            $table->string('purpose', 255)->nullable();
            $table->string('urgency', 30)->default('ปกติ'); // ปกติ, เร่งด่วน

            // Graphic brief & creative details
            $table->json('channels')->nullable();
            $table->string('dimensions', 120)->nullable();
            $table->string('headline', 255)->nullable();
            $table->string('sub_headline', 255)->nullable();
            $table->text('detail')->nullable();
            $table->text('note')->nullable();
            $table->json('reference_files')->nullable();
            $table->string('duplicated_from_code', 32)->nullable();

            // Requester info (synced with appkum_user, never exposing emp_code in UI)
            $table->unsignedBigInteger('requester_id')->nullable();
            $table->string('requester_name', 150);
            $table->string('requester_nickname', 60)->nullable();
            $table->string('department_name', 150);
            $table->string('head_approver_name', 150)->nullable();
            $table->string('assigned_staff_name', 150)->nullable();

            // SLA & Timeline
            $table->unsignedSmallInteger('sla_days')->default(7);
            $table->unsignedSmallInteger('revision_count')->default(0);
            $table->unsignedSmallInteger('extra_days')->default(0);
            $table->date('deadline_date');
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('requester_confirmed_at')->nullable();
            $table->timestamp('last_activity_at')->useCurrent();

            // Retroactive Mode (Item 7)
            $table->boolean('is_retroactive')->default(false);
            $table->date('actual_used_date')->nullable();
            $table->text('retroactive_reason')->nullable();

            // Completeness Check (Item 2) & Workflow Status (Item 5)
            $table->string('completeness_status', 20)->default('pending'); // pending, complete, need_info, incomplete
            $table->unsignedSmallInteger('info_request_count')->default(0);
            $table->string('status', 60)->default('รอยืนยันข้อมูล');
            $table->unsignedTinyInteger('approval_step')->default(1); // 1=Requester signed, 2=Head signed, 3=Manager CC signed

            // 3-Step e-Signature (Item 3)
            $table->longText('requester_signature')->nullable();
            $table->string('head_signer_name', 150)->nullable();
            $table->longText('head_signature')->nullable();
            $table->timestamp('head_signed_at')->nullable();
            $table->text('head_note')->nullable();

            $table->string('manager_cc_signer_name', 150)->nullable();
            $table->longText('manager_cc_signature')->nullable();
            $table->timestamp('manager_cc_signed_at')->nullable();
            $table->text('manager_cc_note')->nullable();

            $table->timestamps();

            $table->index(['media_type', 'status']);
            $table->index(['department_name', 'created_at']);
            $table->index('last_activity_at');
        });

        Schema::create('media_request_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_request_id')->constrained('media_requests')->cascadeOnDelete();
            $table->string('author_name', 150);
            $table->string('author_role', 80)->nullable();
            $table->string('comment_type', 30)->default('general'); // general, request_info, revision, status_update
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_request_comments');
        Schema::dropIfExists('media_requests');
    }
};

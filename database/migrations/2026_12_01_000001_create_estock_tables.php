<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estock_items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->string('category', 100);
            $table->text('description')->nullable();
            $table->string('image', 500)->nullable();
            $table->string('unit', 50)->default('ชิ้น');
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });

        Schema::create('estock_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('department', 150);
            $table->string('requester_name', 150);
            $table->date('needed_date');
            $table->date('return_date')->nullable();
            $table->text('reason');
            $table->text('note')->nullable();
            $table->boolean('is_retroactive')->default(false);
            $table->string('status', 80)->default('รอหัวหน้าอนุมัติ');
            $table->longText('requester_signature')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('stock_cut_at')->nullable();
            $table->timestamps();
        });

        Schema::create('estock_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('estock_requests')->cascadeOnDelete();
            $table->foreignId('item_id')->nullable()->constrained('estock_items')->nullOnDelete();
            $table->string('item_name');
            $table->string('unit', 50);
            $table->integer('qty');
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('estock_stock_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->nullable()->constrained('estock_items')->nullOnDelete();
            $table->string('item_name');
            $table->string('type', 10); // IN or OUT
            $table->integer('qty');
            $table->string('unit', 50);
            $table->integer('balance_after');
            $table->text('note')->nullable();
            $table->string('recorded_by', 150)->default('Admin CC');
            $table->timestamp('recorded_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estock_stock_logs');
        Schema::dropIfExists('estock_request_items');
        Schema::dropIfExists('estock_requests');
        Schema::dropIfExists('estock_items');
    }
};

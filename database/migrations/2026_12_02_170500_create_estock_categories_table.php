<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estock_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('description', 255)->nullable();
            $table->boolean('is_returnable')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            ['name' => 'สื่อสิ่งพิมพ์', 'description' => 'โบรชัวร์ แคตตาล็อก ใบปลิว และสื่อประชาสัมพันธ์สิ่งพิมพ์', 'is_returnable' => false, 'sort_order' => 1],
            ['name' => 'ของที่ระลึก', 'description' => 'ปากกา สมุดโน้ต ของพรีเมียมสำหรับมอบลูกค้าและงานสัมมนา', 'is_returnable' => false, 'sort_order' => 2],
            ['name' => 'เอกสารสำนักงาน', 'description' => 'แฟ้มเอกสารบริษัท ซองเอกสาร และอุปกรณ์สำนักงานฝ่าย CC', 'is_returnable' => false, 'sort_order' => 3],
            ['name' => 'อุปกรณ์ออกบูธ', 'description' => 'Roll-up, Backdrop, โต๊ะชงชิม และอุปกรณ์ออกบูธที่ต้องเซ็นรับคืน', 'is_returnable' => true, 'sort_order' => 4],
        ];

        foreach ($defaults as $row) {
            DB::table('estock_categories')->insert(array_merge($row, [
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('estock_categories');
    }
};

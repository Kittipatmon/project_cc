<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cc_media_services', function (Blueprint $table) {
            $table->id();
            $table->string('media_type', 20); // graphic, video, photo
            $table->string('category_label', 80);
            $table->string('subtype', 120);
            $table->text('description')->nullable();
            $table->string('icon', 60)->default('fa-palette');
            $table->unsignedSmallInteger('sla_days')->default(7);
            $table->unsignedSmallInteger('revision_days')->default(3);
            $table->string('revision_note', 120)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cc_media_services');
    }
};

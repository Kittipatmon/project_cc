<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('media_requests', 'satisfaction_rating')) {
                $table->unsignedTinyInteger('satisfaction_rating')->nullable()->after('requester_confirmed_at');
            }
            if (!Schema::hasColumn('media_requests', 'satisfaction_comment')) {
                $table->text('satisfaction_comment')->nullable()->after('satisfaction_rating');
            }
        });
    }

    public function down(): void
    {
        Schema::table('media_requests', function (Blueprint $table) {
            if (Schema::hasColumn('media_requests', 'satisfaction_comment')) {
                $table->dropColumn('satisfaction_comment');
            }
            if (Schema::hasColumn('media_requests', 'satisfaction_rating')) {
                $table->dropColumn('satisfaction_rating');
            }
        });
    }
};

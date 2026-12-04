<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('estock_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('estock_requests', 'actual_used_date')) {
                $table->date('actual_used_date')->nullable()->after('is_retroactive');
            }
            if (!Schema::hasColumn('estock_requests', 'retroactive_reason')) {
                $table->text('retroactive_reason')->nullable()->after('actual_used_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('estock_requests', function (Blueprint $table) {
            $table->dropColumn(['actual_used_date', 'retroactive_reason']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('estock_items', 'is_published')) {
            Schema::table('estock_items', function (Blueprint $table) {
                $table->boolean('is_published')->default(true)->after('expiry_date');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('estock_items', 'is_published')) {
            Schema::table('estock_items', function (Blueprint $table) {
                $table->dropColumn('is_published');
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('estock_request_items', function (Blueprint $table) {
            $table->date('return_date')->nullable()->after('unit_cost');
            $table->string('return_status', 50)->nullable()->after('return_date'); // null | รอคืนอุปกรณ์ | คืนแล้ว
            $table->string('return_signer_name', 150)->nullable()->after('return_status');
            $table->text('return_note')->nullable()->after('return_signer_name');
            $table->longText('return_signature')->nullable()->after('return_note');
            $table->timestamp('returned_at')->nullable()->after('return_signature');
        });
    }

    public function down(): void
    {
        Schema::table('estock_request_items', function (Blueprint $table) {
            $table->dropColumn([
                'return_date',
                'return_status',
                'return_signer_name',
                'return_note',
                'return_signature',
                'returned_at',
            ]);
        });
    }
};

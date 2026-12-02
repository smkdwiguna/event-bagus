<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('voucher_code')->nullable()->after('qr_token');
            $table->string('ticket_type')->default('Reguler')->after('voucher_code');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['voucher_code', 'ticket_type']);
        });
    }
};

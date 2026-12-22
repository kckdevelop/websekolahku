<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whatsapp_settings', function (Blueprint $table) {
            $table->text('grup_wa_pesan')->nullable()->after('otp_via_log');
            $table->string('grup_wa_link')->nullable()->after('grup_wa_pesan');
        });

        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->timestamp('wa_grup_sent_at')->nullable()->after('pembayaran_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('whatsapp_settings', function (Blueprint $table) {
            $table->dropColumn(['grup_wa_pesan', 'grup_wa_link']);
        });

        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn('wa_grup_sent_at');
        });
    }
};


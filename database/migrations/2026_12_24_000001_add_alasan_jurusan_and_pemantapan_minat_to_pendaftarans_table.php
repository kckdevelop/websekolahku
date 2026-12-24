<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->json('alasan_memilih_jurusan')->nullable()->after('gaya_belajar_verified_at');
            $table->string('alasan_memilih_jurusan_lainnya')->nullable()->after('alasan_memilih_jurusan');
            $table->json('pemantapan_minat')->nullable()->after('alasan_memilih_jurusan_lainnya');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn([
                'alasan_memilih_jurusan',
                'alasan_memilih_jurusan_lainnya',
                'pemantapan_minat',
            ]);
        });
    }
};


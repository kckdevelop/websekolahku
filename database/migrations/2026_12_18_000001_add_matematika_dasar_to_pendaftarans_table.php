<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->unsignedSmallInteger('matematika_skor')->nullable()->after('gaya_belajar_verified_at');
            $table->unsignedSmallInteger('matematika_benar')->nullable()->after('matematika_skor');
            $table->unsignedSmallInteger('matematika_total')->nullable()->after('matematika_benar');
            $table->json('matematika_jawaban')->nullable()->after('matematika_total');
            $table->timestamp('matematika_verified_at')->nullable()->after('matematika_jawaban');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn([
                'matematika_skor',
                'matematika_benar',
                'matematika_total',
                'matematika_jawaban',
                'matematika_verified_at',
            ]);
        });
    }
};


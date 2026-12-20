<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soal_matematikas', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->text('pertanyaan');
            $table->string('opsi_a');
            $table->string('opsi_b');
            $table->string('opsi_c');
            $table->string('opsi_d');
            $table->string('kunci', 1);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Seed existing questions from config/tes_matematika.php
        $soalConfig = config('tes_matematika.soal', []);
        if (!empty($soalConfig)) {
            $now = now();
            $rows = [];
            foreach ($soalConfig as $index => $item) {
                $rows[] = [
                    'urutan'     => $item['id'] ?? ($index + 1),
                    'pertanyaan' => $item['pertanyaan'],
                    'opsi_a'     => $item['opsi']['A'] ?? '',
                    'opsi_b'     => $item['opsi']['B'] ?? '',
                    'opsi_c'     => $item['opsi']['C'] ?? '',
                    'opsi_d'     => $item['opsi']['D'] ?? '',
                    'kunci'      => strtoupper($item['kunci'] ?? 'A'),
                    'aktif'      => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('soal_matematikas')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('soal_matematikas');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrian_units', function (Blueprint $table) {
            $table->id();
            $table->string('unit', 100);
            $table->string('kode_unit', 10)->unique();
            $table->enum('status', ['aktif', 'non-aktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('antrian_lokets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_loket', 100);
            $table->foreignId('unit_id')->constrained('antrian_units')->cascadeOnDelete();
            $table->enum('status', ['aktif', 'non-aktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('antrian_panggilans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('antrian_units')->cascadeOnDelete();
            $table->foreignId('loket_id')->nullable()->constrained('antrian_lokets')->nullOnDelete();
            $table->string('nomor_antrian', 20);
            $table->enum('status', ['waiting', 'called', 'done', 'skipped'])->default('waiting');
            $table->boolean('is_announced')->default(false);
            $table->timestamp('dipanggil_at')->nullable();
            $table->timestamp('diproses_at')->nullable();
            $table->timestamps();
        });

        Schema::create('antrian_log_panggilans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_antrian', 20);
            $table->foreignId('unit_id')->constrained('antrian_units')->cascadeOnDelete();
            $table->foreignId('loket_id')->nullable()->constrained('antrian_lokets')->nullOnDelete();
            $table->timestamp('dipanggil_at')->nullable();
            $table->timestamp('diproses_at')->nullable();
            $table->enum('status', ['waiting', 'called', 'done', 'skipped']);
            $table->timestamps();
        });

        Schema::create('antrian_running_texts', function (Blueprint $table) {
            $table->id();
            $table->string('text', 500);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('antrian_video_settings', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('video_path')->nullable();
            $table->string('embed_url', 500)->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrian_video_settings');
        Schema::dropIfExists('antrian_running_texts');
        Schema::dropIfExists('antrian_log_panggilans');
        Schema::dropIfExists('antrian_panggilans');
        Schema::dropIfExists('antrian_lokets');
        Schema::dropIfExists('antrian_units');
    }
};


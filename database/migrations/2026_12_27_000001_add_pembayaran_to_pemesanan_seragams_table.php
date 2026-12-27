<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan_seragams', function (Blueprint $table) {
            $table->unsignedInteger('total_bayar')->default(0)->after('total_harga');
            $table->string('status_pembayaran')->default('belum_bayar')->after('total_bayar');
        });

        Schema::create('pemesanan_seragam_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_seragam_id')->constrained('pemesanan_seragams')->cascadeOnDelete();
            $table->date('tanggal_bayar');
            $table->unsignedInteger('nominal');
            $table->string('metode')->default('tunai');
            $table->string('keterangan')->nullable();
            $table->string('petugas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_seragam_pembayarans');

        Schema::table('pemesanan_seragams', function (Blueprint $table) {
            $table->dropColumn(['total_bayar', 'status_pembayaran']);
        });
    }
};


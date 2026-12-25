<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seragam_items', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori')->default('Umum');
            $table->unsignedInteger('harga_standar');
            $table->unsignedInteger('harga_jumbo')->nullable();
            $table->boolean('punya_ukuran')->default(false);
            $table->string('pilihan_ukuran')->nullable()->default('S,M,L,XL,2XL,3XL,4XL,5XL,6XL,Jumbo');
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pemesanan_seragams', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pemesanan')->unique();
            $table->foreignId('pendaftaran_id')->nullable()->constrained('pendaftarans')->nullOnDelete();
            $table->string('no_daftar')->nullable();
            $table->string('nama_pemesan');
            $table->string('jurusan')->nullable();
            $table->string('no_hp')->nullable();
            $table->date('tanggal_pesan');
            $table->unsignedInteger('total_harga')->default(0);
            $table->string('status')->default('dipesan'); // dipesan | diproses | selesai
            $table->text('catatan')->nullable();
            $table->string('petugas');
            $table->timestamps();
        });

        Schema::create('pemesanan_seragam_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_seragam_id')->constrained('pemesanan_seragams')->cascadeOnDelete();
            $table->foreignId('seragam_item_id')->nullable()->constrained('seragam_items')->nullOnDelete();
            $table->string('nama_item');
            $table->string('varian')->nullable(); // standar | jumbo | null
            $table->string('ukuran')->nullable(); // S, M, L, XL, XXL, XXXL, etc.
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_seragam_items');
        Schema::dropIfExists('pemesanan_seragams');
        Schema::dropIfExists('seragam_items');
    }
};


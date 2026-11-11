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
        if (!Schema::hasTable('siswa_akuns')) {
            Schema::create('siswa_akuns', function (Blueprint $table) {
                $table->id();
                $table->string('no_wa', 20)->unique();
                $table->string('password');
                $table->boolean('is_verified')->default(false);
                $table->string('otp_code', 6)->nullable();
                $table->timestamp('otp_expires_at')->nullable();
                $table->timestamp('last_otp_sent_at')->nullable();
                $table->string('tahun_aktif', 10)->default(date('Y'));
                $table->timestamps();
            });
            return;
        }

        // Jika kolom lama 'email' masih ada, hapus unique constraint & kolomnya
        if (Schema::hasColumn('siswa_akuns', 'email')) {
            try {
                Schema::table('siswa_akuns', function (Blueprint $table) {
                    $table->dropUnique('siswa_akuns_email_unique');
                });
            } catch (\Throwable $e) {
                // Abaikan jika index sudah tidak ada
            }
            try {
                Schema::table('siswa_akuns', function (Blueprint $table) {
                    $table->dropColumn('email');
                });
            } catch (\Throwable $e) {}
        }

        if (Schema::hasColumn('siswa_akuns', 'nama')) {
            try {
                Schema::table('siswa_akuns', function (Blueprint $table) {
                    $table->dropColumn('nama');
                });
            } catch (\Throwable $e) {}
        }

        if (Schema::hasColumn('siswa_akuns', 'no_hp')) {
            try {
                Schema::table('siswa_akuns', function (Blueprint $table) {
                    $table->dropColumn('no_hp');
                });
            } catch (\Throwable $e) {}
        }

        // Tambahkan kolom-kolom WhatsApp & OTP yang dibutuhkan
        Schema::table('siswa_akuns', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa_akuns', 'no_wa')) {
                $table->string('no_wa', 20)->unique()->after('id');
            }
            if (!Schema::hasColumn('siswa_akuns', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('password');
            }
            if (!Schema::hasColumn('siswa_akuns', 'otp_code')) {
                $table->string('otp_code', 6)->nullable()->after('is_verified');
            }
            if (!Schema::hasColumn('siswa_akuns', 'otp_expires_at')) {
                $table->timestamp('otp_expires_at')->nullable()->after('otp_code');
            }
            if (!Schema::hasColumn('siswa_akuns', 'last_otp_sent_at')) {
                $table->timestamp('last_otp_sent_at')->nullable()->after('otp_expires_at');
            }
            if (!Schema::hasColumn('siswa_akuns', 'tahun_aktif')) {
                $table->string('tahun_aktif', 10)->default(date('Y'))->after('last_otp_sent_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('siswa_akuns')) {
            Schema::table('siswa_akuns', function (Blueprint $table) {
                if (Schema::hasColumn('siswa_akuns', 'tahun_aktif')) {
                    $table->dropColumn('tahun_aktif');
                }
                if (Schema::hasColumn('siswa_akuns', 'last_otp_sent_at')) {
                    $table->dropColumn('last_otp_sent_at');
                }
                if (Schema::hasColumn('siswa_akuns', 'otp_expires_at')) {
                    $table->dropColumn('otp_expires_at');
                }
                if (Schema::hasColumn('siswa_akuns', 'otp_code')) {
                    $table->dropColumn('otp_code');
                }
                if (Schema::hasColumn('siswa_akuns', 'is_verified')) {
                    $table->dropColumn('is_verified');
                }
                if (Schema::hasColumn('siswa_akuns', 'no_wa')) {
                    $table->dropColumn('no_wa');
                }
            });
        }
    }
};


<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTesTanggalLahirTest extends TestCase
{
    use RefreshDatabase;

    private function createVerifiedPendaftaran(string $tanggalLahir = '2011-07-02'): Pendaftaran
    {
        return Pendaftaran::create([
            'no_daftar' => 'MSB27-01-041',
            'tahun_aktif' => '2026',
            'gelombang' => 'Gelombang 1',
            'nama_lengkap' => 'AHMAD TEST',
            'tempat_lahir' => 'Bantul',
            'tanggal_lahir' => $tanggalLahir,
            'jenis_kelamin' => 'L',
            'agama' => 'islam',
            'no_hp_siswa' => '081234567890',
            'asal_sekolah' => 'SMP N 1 BANTUL',
            'nama_ayah' => 'BUDI',
            'nama_ibu' => 'SITI',
            'no_hp_ortu' => '081234567891',
            'alamat_lengkap' => 'Bantul',
            'pilihan_1' => 'RPL',
            'pilihan_2' => 'TKR',
            'pilihan_3' => 'TPM',
            'status' => 'verifikasi',
            'verified_at' => now(),
        ]);
    }

    public function test_login_tes_matches_single_digit_day_and_month_with_dropdowns(): void
    {
        $pendaftaran = $this->createVerifiedPendaftaran('2011-07-02');

        $response = $this->post(route('spmb.tes-gaya-belajar.login.post'), [
            'no_daftar' => 'MSB27-01-041',
            'tgl' => '2',
            'bulan' => '7',
            'tahun' => '2011',
        ]);

        $response->assertRedirect(route('spmb.tes-gaya-belajar'));
        $this->assertEquals($pendaftaran->id, session('gaya_belajar_pendaftaran_id'));
    }

    public function test_login_tes_matches_zero_padded_day_and_month_with_dropdowns(): void
    {
        $pendaftaran = $this->createVerifiedPendaftaran('2011-07-02');

        $response = $this->post(route('spmb.tes-gaya-belajar.login.post'), [
            'no_daftar' => 'MSB27-01-041',
            'tgl' => '02',
            'bulan' => '07',
            'tahun' => '2011',
        ]);

        $response->assertRedirect(route('spmb.tes-gaya-belajar'));
        $this->assertEquals($pendaftaran->id, session('gaya_belajar_pendaftaran_id'));
    }

    public function test_login_tes_rejects_invalid_calendar_date(): void
    {
        $this->createVerifiedPendaftaran('2011-07-02');

        $response = $this->from(route('spmb.tes-gaya-belajar.login'))
            ->post(route('spmb.tes-gaya-belajar.login.post'), [
                'no_daftar' => 'MSB27-01-041',
                'tgl' => '31',
                'bulan' => '02',
                'tahun' => '2011',
            ]);

        $response->assertRedirect(route('spmb.tes-gaya-belajar.login'));
        $response->assertSessionHasErrors('tanggal_lahir');
    }

    public function test_login_tes_rejects_mismatched_date(): void
    {
        $this->createVerifiedPendaftaran('2011-07-02');

        $response = $this->from(route('spmb.tes-gaya-belajar.login'))
            ->post(route('spmb.tes-gaya-belajar.login.post'), [
                'no_daftar' => 'MSB27-01-041',
                'tgl' => '03',
                'bulan' => '07',
                'tahun' => '2011',
            ]);

        $response->assertRedirect(route('spmb.tes-gaya-belajar.login'));
        $response->assertSessionHasErrors('tanggal_lahir');
    }
}


<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use App\Models\SiswaAkun;
use App\Models\SpmbGelombang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SpmbFormulirTest extends TestCase
{
    use RefreshDatabase;

    private function createSiswaDanGelombang(): array
    {
        $siswa = SiswaAkun::create([
            'no_wa'       => '081234567890',
            'password'    => bcrypt('password'),
            'is_verified' => true,
            'tahun_aktif' => '2026',
        ]);

        $gelombang = SpmbGelombang::create([
            'nama_gelombang' => 'Gelombang 1',
            'kode_gelombang' => 1,
            'tahun_ajaran'   => '2026/2027',
            'is_aktif'       => true,
        ]);

        return [$siswa, $gelombang];
    }

    public function test_full_multi_step_formulir_with_file_upload_saves_successfully(): void
    {
        Storage::fake('public');
        [$siswa, $gelombang] = $this->createSiswaDanGelombang();

        $this->withSession(['siswa_akun_id' => $siswa->id]);

        // Step 1
        $this->post(route('spmb.formulir.simpan', 1), [
            'nama_lengkap' => 'Budi Santoso',
            'tempat_lahir' => 'Sleman',
            'tgl'          => '15',
            'bulan'        => '05',
            'tahun'        => '2010',
            'jenkel'       => 'L',
            'agama'        => 'islam',
            'asal_sekolah' => 'SMPN 1 Sleman',
        ])->assertRedirect(route('spmb.formulir', 2));

        // Step 2
        $this->post(route('spmb.formulir.simpan', 2), [
            'nama_ayah'      => 'Slamet',
            'pekerjaan_ayah' => 'Wiraswasta',
            'no_hp_ortu'     => '081299998888',
        ])->assertRedirect(route('spmb.formulir', 3));

        // Step 3
        $this->post(route('spmb.formulir.simpan', 3), [
            'rt_asal'           => '01',
            'desa_asal'         => 'Caturtunggal',
            'kecamatan_asal'    => 'Depok',
            'kabupaten_asal'    => 'Sleman',
            'provinsi_asal'     => 'DI Yogyakarta',
            'rt_tinggal'        => '01',
            'desa_tinggal'      => 'Caturtunggal',
            'kecamatan_tinggal' => 'Depok',
            'kabupaten_tinggal' => 'Sleman',
            'provinsi_tinggal'  => 'DI Yogyakarta',
        ])->assertRedirect(route('spmb.formulir', 4));

        // Step 4 (dengan upload berkas)
        $akta = UploadedFile::fake()->image('akta.jpg');
        $kk   = UploadedFile::fake()->image('kk.png');

        $this->post(route('spmb.formulir.simpan', 4), [
            'gelombang_id' => $gelombang->id,
            'pil1'         => 'RPL',
            'pil2'         => 'TKR',
            'pil3'         => 'TPM',
            'foto_akta'    => $akta,
            'foto_kk'      => $kk,
        ])->assertRedirect(route('spmb.formulir', 5));

        // Step 5 (final submit)
        $response = $this->post(route('spmb.formulir.simpan', 5), [
            'setuju' => '1',
        ]);

        $pendaftaran = Pendaftaran::where('siswa_akun_id', $siswa->id)->first();
        $this->assertNotNull($pendaftaran);
        $response->assertRedirect(route('spmb.sukses', $pendaftaran->id));

        $this->assertNotNull($pendaftaran->foto_akta);
        $this->assertNotNull($pendaftaran->foto_kk);
        Storage::disk('public')->assertExists($pendaftaran->foto_akta);
        Storage::disk('public')->assertExists($pendaftaran->foto_kk);
    }

    public function test_step_5_redirects_gracefully_when_session_form_data_is_missing(): void
    {
        [$siswa] = $this->createSiswaDanGelombang();

        $this->withSession(['siswa_akun_id' => $siswa->id]);

        // Buka langsung step 5 tanpa mengisi step 1-4
        $this->get(route('spmb.formulir', 5))
            ->assertRedirect(route('spmb.formulir', 1));

        // Submit langsung step 5 tanpa data session
        $this->post(route('spmb.formulir.simpan', 5), [
            'setuju' => '1',
        ])->assertRedirect(route('spmb.formulir', 1));

        $this->assertDatabaseCount('pendaftarans', 0);
    }

    public function test_invalid_birth_date_is_rejected_on_step_1(): void
    {
        [$siswa] = $this->createSiswaDanGelombang();

        $this->withSession(['siswa_akun_id' => $siswa->id]);

        $response = $this->post(route('spmb.formulir.simpan', 1), [
            'nama_lengkap' => 'Siti Aminah',
            'tempat_lahir' => 'Bantul',
            'tgl'          => '31',
            'bulan'        => '02',
            'tahun'        => '2010',
            'jenkel'       => 'P',
            'agama'        => 'islam',
            'asal_sekolah' => 'SMPN 2 Bantul',
        ]);

        $response->assertSessionHasErrors('tgl');
    }

    public function test_generate_no_daftar_increments_past_999(): void
    {
        [, $gelombang] = $this->createSiswaDanGelombang();

        Pendaftaran::create([
            'no_daftar'    => 'MSB26-01-999',
            'nama_lengkap' => 'Pendaftar 999',
            'status'       => 'pending',
        ]);

        $nextNo = $gelombang->generateNoDaftar();
        $this->assertSame('MSB26-01-1000', $nextNo);
    }

    public function test_admin_can_delete_siswa_akun_and_guest_cannot(): void
    {
        [$siswa] = $this->createSiswaDanGelombang();

        // Guest tidak boleh menghapus akun
        $this->delete(route('admin.akun-pendaftar.destroy', $siswa->id))
            ->assertRedirect('/login');
        $this->assertDatabaseHas('siswa_akuns', ['id' => $siswa->id]);

        // Admin dapat menghapus akun
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->delete(route('admin.akun-pendaftar.destroy', $siswa->id))
            ->assertRedirect(route('admin.akun-pendaftar.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('siswa_akuns', ['id' => $siswa->id]);
    }

    public function test_statistik_counts_verifikasi_status_correctly(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Pendaftaran::create([
            'no_daftar'    => 'MSB26-01-001',
            'nama_lengkap' => 'Siswa Verifikasi',
            'pil1'         => 'RPL',
            'status'       => 'verifikasi',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pendaftaran.statistik'));
        $response->assertStatus(200);
        $response->assertViewHas('tblStatus', function ($tblStatus) {
            return ($tblStatus['verifikasi']['RPL'] ?? 0) === 1
                && ($tblStatus['verifikasi']['total'] ?? 0) === 1;
        });
    }
}


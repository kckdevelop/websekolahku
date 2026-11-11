<?php

namespace Tests\Feature;

use App\Models\SiswaAkun;
use App\Models\SpmbPageContent;
use App\Models\WhatsappSetting;
use App\Services\FonnteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SpmbRegisterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Pastikan halaman SPMB dibuka untuk pendaftaran
        $content = SpmbPageContent::getSingle();
        $content->update(['is_pendaftaran_open' => true]);

        // Pastikan WhatsAppSetting siap
        WhatsappSetting::getSingle()->update([
            'api_key'     => 'test-fonnte-token-12345',
            'otp_via_log' => false,
        ]);
    }

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get(route('spmb.register'));
        $response->assertStatus(200);
        $response->assertSee('Buat Akun Pendaftaran');
    }

    public function test_registration_creates_account_and_sends_otp_via_fonnte(): void
    {
        // Mock Fonnte API endpoint
        Http::fake([
            'https://api.fonnte.com/send' => Http::response([
                'status'    => true,
                'detail'    => 'success! message in queue',
                'id'        => ['123456'],
                'process'   => 'pending',
                'requestid' => 101,
                'target'    => ['6281234567890'],
            ], 200),
        ]);

        $response = $this->post(route('spmb.register.post'), [
            'no_wa'                 => '081234567890',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('spmb.verifikasi'));

        // Pastikan akun siswa berhasil dibuat di database
        $this->assertDatabaseHas('siswa_akuns', [
            'no_wa'       => '6281234567890',
            'is_verified' => false,
            'tahun_aktif' => date('Y'),
        ]);

        $siswa = SiswaAkun::where('no_wa', '6281234567890')->first();
        $this->assertNotNull($siswa);
        $this->assertNotNull($siswa->otp_code);
        $this->assertEquals(6, strlen($siswa->otp_code));

        // Pastikan API Fonnte dipanggil
        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->hasHeader('Authorization', 'test-fonnte-token-12345')
                && $request['target'] === '6281234567890'
                && str_contains($request['message'], 'Kode verifikasi Anda:');
        });
    }

    public function test_registration_with_otp_via_log_mode(): void
    {
        WhatsappSetting::getSingle()->update(['otp_via_log' => true]);

        $response = $this->post(route('spmb.register.post'), [
            'no_wa'                 => '089876543210',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('spmb.verifikasi'));
        $response->assertSessionHas('warning');

        $siswa = SiswaAkun::where('no_wa', '6289876543210')->first();
        $this->assertNotNull($siswa);
        $this->assertNotNull($siswa->otp_code);
    }

    public function test_registration_fails_if_already_verified(): void
    {
        SiswaAkun::create([
            'no_wa'       => '6281111222233',
            'password'    => bcrypt('password123'),
            'is_verified' => true,
            'tahun_aktif' => date('Y'),
        ]);

        $response = $this->from(route('spmb.register'))->post(route('spmb.register.post'), [
            'no_wa'                 => '081111222233',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('spmb.register'));
        $response->assertSessionHasErrors(['no_wa']);
    }

    public function test_otp_verification_successful(): void
    {
        $siswa = SiswaAkun::create([
            'no_wa'          => '6285556667778',
            'password'       => bcrypt('password123'),
            'is_verified'    => false,
            'otp_code'       => '123456',
            'otp_expires_at' => now()->addMinutes(5),
            'tahun_aktif'    => date('Y'),
        ]);

        $response = $this->withSession(['siswa_pending_id' => $siswa->id])
            ->post(route('spmb.verifikasi.post'), [
                'otp' => '123456',
            ]);

        $response->assertRedirect(route('spmb.formulir'));
        $this->assertTrue($siswa->fresh()->is_verified);
        $this->assertNull($siswa->fresh()->otp_code);
    }
}


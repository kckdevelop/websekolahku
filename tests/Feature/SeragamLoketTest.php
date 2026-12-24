<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use App\Models\PemesananSeragam;
use App\Models\SeragamItem;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeragamLoketTest extends TestCase
{
    use DatabaseTransactions;

    public function test_petugas_seragam_can_login_and_access_dashboard(): void
    {
        $user = User::where('email', 'seragam@smkmuh1bantul.sch.id')->first();
        $this->assertNotNull($user);
        $this->assertEquals('petugas_seragam', $user->role);

        $response = $this->post('/login', [
            'email' => 'seragam',
            'password' => 'seragam123',
        ]);

        $response->assertRedirect(route('petugas.seragam.dashboard'));
        $this->actingAs($user)->get(route('petugas.seragam.dashboard'))->assertStatus(200);
    }

    public function test_petugas_seragam_cannot_access_other_loket(): void
    {
        $user = User::where('email', 'seragam@smkmuh1bantul.sch.id')->first();

        $this->actingAs($user)
            ->get(route('petugas.pembayaran.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_pengaturan_point_item_dan_ukuran_crud(): void
    {
        $user = User::where('email', 'seragam@smkmuh1bantul.sch.id')->first();

        $this->actingAs($user)
            ->post(route('petugas.seragam.items.store'), [
                'nama' => 'SERAGAM KHUSUS TEST',
                'kategori' => 'Baju / Seragam Jadi',
                'harga_standar' => 125000,
                'harga_jumbo' => 150000,
                'punya_ukuran' => 1,
                'pilihan_ukuran' => 'M,L,XL,XXL',
            ])
            ->assertRedirect(route('petugas.seragam.items'));

        $item = SeragamItem::where('nama', 'SERAGAM KHUSUS TEST')->first();
        $this->assertNotNull($item);
        $this->assertTrue($item->punya_ukuran);
        $this->assertEquals(['M', 'L', 'XL', 'XXL'], $item->daftar_ukuran);
        $this->assertEquals(150000, $item->harga_jumbo);

        $this->actingAs($user)
            ->post(route('petugas.seragam.items.toggle', $item->id))
            ->assertRedirect(route('petugas.seragam.items'));

        $this->assertFalse($item->fresh()->aktif);
    }

    public function test_pemesanan_seragam_bukti_dan_laporan(): void
    {
        $user = User::where('email', 'seragam@smkmuh1bantul.sch.id')->first();

        $pendaftaran = Pendaftaran::create([
            'no_daftar' => 'TEST-SRG-001',
            'nama_lengkap' => 'Budi Santoso',
            'pilihan_jurusan_1' => 'TKJ',
            'verified_at' => now(),
        ]);

        $kain = SeragamItem::where('nama', 'TC PUTIH NO.208')->first();
        $baju = SeragamItem::where('nama', 'OLAH RAGA PENDEK 1 STEL')->first();

        $this->assertNotNull($kain);
        $this->assertNotNull($baju);

        $response = $this->actingAs($user)->post(route('petugas.seragam.store', $pendaftaran->id), [
            'tanggal_pesan' => '2026-12-21',
            'catatan' => 'Ambil minggu depan',
            'items' => [
                [
                    'seragam_item_id' => $kain->id,
                    'varian' => 'jumbo',
                    'qty' => 2,
                ],
                [
                    'seragam_item_id' => $baju->id,
                    'ukuran' => 'XL',
                    'qty' => 1,
                ],
            ],
        ]);

        $pesanan = PemesananSeragam::where('pendaftaran_id', $pendaftaran->id)->first();
        $this->assertNotNull($pesanan);
        // 2 * 190.000 + 1 * 110.000 = 490.000
        $this->assertEquals(490000, $pesanan->total_harga);

        $response->assertRedirect(route('petugas.seragam.bukti', $pesanan->id));

        $this->actingAs($user)
            ->get(route('petugas.seragam.bukti', $pesanan->id))
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertSee('TC PUTIH NO.208')
            ->assertSee('XL');

        $this->actingAs($user)
            ->get(route('petugas.seragam.laporan'))
            ->assertStatus(200)
            ->assertSee($pesanan->kode_pemesanan);
    }

    public function test_ukuran_seragam_kesehatan_menjadi_prioritas_di_pemesanan(): void
    {
        $user = User::where('email', 'seragam@smkmuh1bantul.sch.id')->first();

        $pendaftaran = Pendaftaran::create([
            'no_daftar' => 'TEST-SRG-KES-01',
            'nama_lengkap' => 'Siti Aminah',
            'pilihan_jurusan_1' => 'AKL',
            'ukuran_seragam' => '2XL',
            'verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('petugas.seragam.show', $pendaftaran->id))
            ->assertStatus(200)
            ->assertSee('Ukuran Seragam (Kesehatan)')
            ->assertSee('2XL');

        $this->actingAs($user)
            ->getJson(route('petugas.seragam.cari-pendaftar', ['q' => 'TEST-SRG-KES-01']))
            ->assertStatus(200)
            ->assertJsonFragment([
                'no_daftar' => 'TEST-SRG-KES-01',
                'ukuran_seragam' => '2XL',
            ]);
    }
}


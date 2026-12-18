<?php

namespace Tests\Feature;

use App\Models\Pesan;
use App\Models\PesanBalasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesanReplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_reply_to_pesan(): void
    {
        $pesan = Pesan::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subjek' => 'Pertanyaan PPDB',
            'pesan' => 'Kapan pendaftaran dibuka?',
        ]);

        $response = $this->post(route('admin.pesan.reply', $pesan), [
            'balasan' => 'Pendaftaran dibuka bulan Mei.',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseCount('pesan_balasans', 0);
    }

    public function test_admin_can_reply_directly_and_see_reply_on_pesan_pages(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Humas',
            'role' => 'admin',
        ]);

        $pesan = Pesan::create([
            'nama' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'subjek' => 'Kerja Sama Industri',
            'pesan' => 'Kami ingin mengajukan kerja sama magang siswa.',
        ]);

        $indexBefore = $this->actingAs($admin)->get(route('admin.pesan.index'));
        $indexBefore->assertStatus(200);
        $indexBefore->assertSee('Belum Dibalas');

        $replyResponse = $this->actingAs($admin)->post(route('admin.pesan.reply', $pesan), [
            'balasan' => 'Terima kasih Ibu Siti, silakan kirimkan draft MoU ke humas.',
        ]);

        $replyResponse->assertRedirect(route('admin.pesan.show', $pesan));
        $replyResponse->assertSessionHas('success');

        $this->assertDatabaseHas('pesan_balasans', [
            'pesan_id' => $pesan->id,
            'user_id' => $admin->id,
            'balasan' => 'Terima kasih Ibu Siti, silakan kirimkan draft MoU ke humas.',
        ]);

        $showResponse = $this->actingAs($admin)->get(route('admin.pesan.show', $pesan));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Sudah Dibalas (1)');
        $showResponse->assertSee('Admin Humas');
        $showResponse->assertSee('Terima kasih Ibu Siti, silakan kirimkan draft MoU ke humas.');

        $indexAfter = $this->actingAs($admin)->get(route('admin.pesan.index'));
        $indexAfter->assertStatus(200);
        $indexAfter->assertSee('Sudah Dibalas (1)');
    }

    public function test_reply_requires_non_empty_balasan(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $pesan = Pesan::create([
            'nama' => 'Andi',
            'email' => 'andi@example.com',
            'subjek' => 'Lainnya',
            'pesan' => 'Halo admin.',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.pesan.show', $pesan))
            ->post(route('admin.pesan.reply', $pesan), [
                'balasan' => '',
            ]);

        $response->assertRedirect(route('admin.pesan.show', $pesan));
        $response->assertSessionHasErrors('balasan');
        $this->assertDatabaseCount('pesan_balasans', 0);
    }

    public function test_deleting_pesan_also_deletes_its_replies(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $pesan = Pesan::create([
            'nama' => 'Dewi',
            'email' => 'dewi@example.com',
            'subjek' => 'Kritik & Saran',
            'pesan' => 'Mohon info jadwal.',
        ]);

        PesanBalasan::create([
            'pesan_id' => $pesan->id,
            'user_id' => $admin->id,
            'balasan' => 'Jadwal sudah diperbarui.',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.pesan.destroy', $pesan));
        $response->assertRedirect(route('admin.pesan.index'));

        $this->assertDatabaseMissing('pesans', ['id' => $pesan->id]);
        $this->assertDatabaseCount('pesan_balasans', 0);
    }
}


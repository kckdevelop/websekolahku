<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminPesanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $pesans = Pesan::withCount('balasans')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('subjek', 'like', "%{$search}%")
                        ->orWhere('pesan', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pesan.index', compact('pesans', 'search'));
    }

    public function show(Pesan $pesan)
    {
        $pesan->load('balasans.user');

        return view('admin.pesan.show', compact('pesan'));
    }

    public function reply(Request $request, Pesan $pesan)
    {
        $validated = $request->validate([
            'balasan' => 'required|string|max:5000',
        ], [
            'balasan.required' => 'Isi balasan tidak boleh kosong.',
        ]);

        $pesan->balasans()->create([
            'user_id' => $request->user()?->id,
            'balasan' => $validated['balasan'],
        ]);

        try {
            $body = "Halo {$pesan->nama},\n\n"
                . "Terima kasih telah menghubungi kami terkait subjek \"{$pesan->subjek}\".\n\n"
                . "Berikut balasan dari admin:\n"
                . "{$validated['balasan']}\n\n"
                . "Hormat kami,\nAdmin Sekolah";

            Mail::raw($body, function ($message) use ($pesan) {
                $message->to($pesan->email, $pesan->nama)
                    ->subject('Balasan: ' . $pesan->subjek);
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email balasan pesan.', [
                'pesan_id' => $pesan->id,
                'email' => $pesan->email,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('admin.pesan.show', $pesan)
            ->with('success', 'Balasan berhasil dikirim dan ditampilkan.');
    }

    public function destroy(Pesan $pesan)
    {
        $pesan->delete();
        return redirect()->route('admin.pesan.index')->with('success', 'Pesan berhasil dihapus.');
    }
}

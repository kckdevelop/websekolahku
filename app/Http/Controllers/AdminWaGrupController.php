<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\SpmbGelombang;
use App\Models\WhatsappSetting;
use App\Services\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminWaGrupController extends Controller
{
    /**
     * Halaman Kirim Link Grup WhatsApp.
     */
    public function index(Request $request)
    {
        $setting    = WhatsappSetting::getSingle();
        $gelombangs = SpmbGelombang::orderBy('tanggal_mulai', 'asc')->get();

        $query = Pendaftaran::orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%{$s}%")
                  ->orWhere('no_daftar', 'like', "%{$s}%")
                  ->orWhere('no_hp_siswa', 'like', "%{$s}%")
                  ->orWhere('no_hp_ortu', 'like', "%{$s}%");
            });
        }

        if ($request->filled('gelombang')) {
            $query->where('gelombang', $request->gelombang);
        }

        if ($request->input('status_kirim') === 'terkirim') {
            $query->whereNotNull('wa_grup_sent_at');
        } elseif ($request->input('status_kirim') === 'belum') {
            $query->whereNull('wa_grup_sent_at');
        }

        $pendaftarans   = $query->paginate(50)->withQueryString();
        $totalPendaftar = Pendaftaran::count();
        $totalTerkirim  = Pendaftaran::whereNotNull('wa_grup_sent_at')->count();
        $totalBelum     = $totalPendaftar - $totalTerkirim;

        return view('admin.wa_grup.index', compact(
            'setting',
            'gelombangs',
            'pendaftarans',
            'totalPendaftar',
            'totalTerkirim',
            'totalBelum'
        ));
    }

    /**
     * Simpan template kata-kata dan link grup WhatsApp.
     */
    public function updateTemplate(Request $request)
    {
        $request->validate([
            'grup_wa_pesan' => 'required|string|max:2000',
            'grup_wa_link'  => 'required|url|max:500',
        ], [
            'grup_wa_pesan.required' => 'Kata-kata / pesan wajib diisi.',
            'grup_wa_link.required'  => 'Link grup WhatsApp wajib diisi.',
            'grup_wa_link.url'       => 'Format link grup WhatsApp harus berupa URL yang valid (contoh: https://chat.whatsapp.com/...).',
        ]);

        $setting = WhatsappSetting::getSingle();
        $setting->update([
            'grup_wa_pesan' => trim($request->grup_wa_pesan),
            'grup_wa_link'  => trim($request->grup_wa_link),
        ]);

        return redirect()->route('admin.wa-grup.index')
            ->with('success', 'Kata-kata dan link grup WhatsApp berhasil disimpan!');
    }

    /**
     * Kirim link grup WhatsApp secara manual ke satu pendaftar via Fonnte.
     */
    public function kirim(Request $request, Pendaftaran $pendaftaran)
    {
        $setting = WhatsappSetting::getSingle();

        $pesan = trim((string) ($request->input('grup_wa_pesan') ?: $setting->grup_wa_pesan));
        $link  = trim((string) ($request->input('grup_wa_link') ?: $setting->grup_wa_link));

        if (empty($pesan) || empty($link)) {
            return response()->json([
                'success' => false,
                'message' => 'Kata-kata dan link grup WhatsApp belum diisi. Silakan isi terlebih dahulu.',
            ], 422);
        }

        $noHp = trim((string) ($pendaftaran->no_hp_siswa ?: $pendaftaran->no_hp_ortu));
        if (empty($noHp)) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP pendaftar tidak tersedia.',
            ], 422);
        }

        $message = str_replace(
            ['{nama}', '{no_daftar}'],
            [$pendaftaran->nama_lengkap, $pendaftaran->no_daftar ?? ''],
            $pesan
        );

        if (str_contains($message, '{link}')) {
            $message = str_replace('{link}', $link, $message);
        } else {
            $message .= "\n\n" . $link;
        }

        try {
            $service = new FonnteService();
            $success = $service->sendMessage($noHp, $message);

            if ($success) {
                $pendaftaran->update([
                    'wa_grup_sent_at' => now(),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Link grup WhatsApp berhasil dikirim ke ' . $pendaftaran->nama_lengkap . ' (' . $noHp . ').',
                    'sent_at' => $pendaftaran->wa_grup_sent_at->format('d/m/Y H:i'),
                ]);
            }

            $detail = $service->getLastError();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan' . ($detail ? ": {$detail}" : '. Pastikan Token Fonnte aktif dan device terhubung.'),
            ], 400);
        } catch (\Throwable $e) {
            Log::error('AdminWaGrupController: kirim exception: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }
}


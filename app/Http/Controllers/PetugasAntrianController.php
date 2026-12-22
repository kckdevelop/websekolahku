<?php

namespace App\Http\Controllers;

use App\Models\AntrianLogPanggilan;
use App\Models\AntrianLoket;
use App\Models\AntrianPanggilan;
use Illuminate\Http\Request;

class PetugasAntrianController extends Controller
{
    /**
     * Ambil konteks loket & status antrian aktif (dipakai di halaman antrian & widget daftar pendaftar).
     */
    public static function getLoketContext(Request $request): array
    {
        $lokets = AntrianLoket::with('unit')
            ->where('status', 'aktif')
            ->whereHas('unit', fn ($q) => $q->where('status', 'aktif'))
            ->orderBy('id')
            ->get();

        $loket = null;
        if ($request->filled('loket_id')) {
            $loket = $lokets->firstWhere('id', (int) $request->loket_id);
        } elseif (session('petugas_antrian_loket_id')) {
            $loket = $lokets->firstWhere('id', (int) session('petugas_antrian_loket_id'));
        }

        if (!$loket && $lokets->isNotEmpty()) {
            $loket = $lokets->first();
        }

        if ($loket) {
            session(['petugas_antrian_loket_id' => $loket->id]);
        }

        $antrianSekarang = null;
        $antrianProses = null;
        $antrianMenunggu = collect();
        $antrianDilewati = collect();

        if ($loket) {
            $antrianSekarang = AntrianPanggilan::with('unit')
                ->where('loket_id', $loket->id)
                ->where('status', 'called')
                ->whereDate('created_at', today())
                ->orderBy('dipanggil_at', 'desc')
                ->first();

            $antrianProses = AntrianPanggilan::with('unit')
                ->where('loket_id', $loket->id)
                ->where('status', 'done')
                ->whereDate('created_at', today())
                ->orderBy('diproses_at', 'desc')
                ->first();

            $antrianMenunggu = AntrianPanggilan::where('unit_id', $loket->unit_id)
                ->where('status', 'waiting')
                ->whereDate('created_at', today())
                ->orderBy('created_at', 'asc')
                ->get();

            $antrianDilewati = AntrianPanggilan::with('unit')
                ->where('unit_id', $loket->unit_id)
                ->where('status', 'skipped')
                ->whereDate('created_at', today())
                ->latest()
                ->limit(10)
                ->get();
        }

        return compact(
            'lokets',
            'loket',
            'antrianSekarang',
            'antrianProses',
            'antrianMenunggu',
            'antrianDilewati'
        );
    }

    /**
     * Halaman pemanggilan & proses antrian untuk petugas pendaftaran.
     */
    public function index(Request $request)
    {
        return view('petugas.antrian.index', self::getLoketContext($request));
    }

    /**
     * Panggil antrian berikutnya untuk loket ini.
     */
    public function panggil($loketId)
    {
        $loket = AntrianLoket::with('unit')->findOrFail($loketId);

        $sedangDipanggil = AntrianPanggilan::where('loket_id', $loket->id)
            ->where('status', 'called')
            ->whereDate('created_at', today())
            ->exists();

        if ($sedangDipanggil) {
            return redirect()->back()->with('error', 'Selesaikan atau lewati antrian yang sedang dipanggil terlebih dahulu.');
        }

        $antrian = AntrianPanggilan::where('unit_id', $loket->unit_id)
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'asc')
            ->first();

        if (!$antrian) {
            return redirect()->back()->with('error', 'Tidak ada antrian menunggu untuk unit ini.');
        }

        $antrian->update([
            'loket_id'     => $loket->id,
            'status'       => 'called',
            'is_announced' => false,
            'dipanggil_at' => now(),
        ]);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} dipanggil ke {$loket->nama_loket}.");
    }

    /**
     * Ulangi pemanggilan antrian yang sedang dipanggil.
     */
    public function ulang($loketId)
    {
        $loket = AntrianLoket::findOrFail($loketId);

        $antrian = AntrianPanggilan::where('loket_id', $loket->id)
            ->where('status', 'called')
            ->whereDate('created_at', today())
            ->orderBy('dipanggil_at', 'desc')
            ->first();

        if (!$antrian) {
            return redirect()->back()->with('error', 'Tidak ada antrian yang sedang dipanggil.');
        }

        $antrian->update([
            'is_announced' => false,
            'dipanggil_at' => now(),
        ]);

        return redirect()->back()->with('success', "Memanggil ulang antrian {$antrian->nomor_antrian}.");
    }

    /**
     * Proses antrian yang sedang dipanggil (catat ke log & tandai selesai).
     */
    public function proses($loketId)
    {
        $loket = AntrianLoket::findOrFail($loketId);

        $antrian = AntrianPanggilan::where('loket_id', $loket->id)
            ->where('status', 'called')
            ->whereDate('created_at', today())
            ->orderBy('dipanggil_at', 'desc')
            ->first();

        if (!$antrian) {
            return redirect()->back()->with('error', 'Tidak ada antrian yang sedang dipanggil.');
        }

        $now = now();

        AntrianLogPanggilan::create([
            'nomor_antrian' => $antrian->nomor_antrian,
            'unit_id'       => $antrian->unit_id,
            'loket_id'      => $antrian->loket_id,
            'dipanggil_at'  => $antrian->dipanggil_at ?? $now,
            'diproses_at'   => $now,
            'status'        => 'done',
        ]);

        $antrian->update([
            'status'      => 'done',
            'diproses_at' => $now,
        ]);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} sedang/telah diproses.");
    }

    /**
     * Lewati antrian yang sedang dipanggil.
     */
    public function lewati($loketId)
    {
        $loket = AntrianLoket::findOrFail($loketId);

        $antrian = AntrianPanggilan::where('loket_id', $loket->id)
            ->where('status', 'called')
            ->whereDate('created_at', today())
            ->orderBy('dipanggil_at', 'desc')
            ->first();

        if (!$antrian) {
            return redirect()->back()->with('error', 'Tidak ada antrian untuk dilewati.');
        }

        $antrian->update([
            'status'       => 'skipped',
            'loket_id'     => null,
            'dipanggil_at' => null,
            'is_announced' => false,
        ]);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} dilewati.");
    }

    /**
     * Panggil ulang antrian dari daftar dilewati.
     */
    public function panggilUlang(Request $request, $loketId)
    {
        $request->validate(['id' => 'required|integer']);

        $loket = AntrianLoket::findOrFail($loketId);

        $sedangDipanggil = AntrianPanggilan::where('loket_id', $loket->id)
            ->where('status', 'called')
            ->whereDate('created_at', today())
            ->exists();

        if ($sedangDipanggil) {
            return redirect()->back()->with('error', 'Selesaikan atau lewati antrian yang sedang dipanggil terlebih dahulu.');
        }

        $antrian = AntrianPanggilan::where('id', $request->id)
            ->where('unit_id', $loket->unit_id)
            ->where('status', 'skipped')
            ->first();

        if (!$antrian) {
            return redirect()->back()->with('error', 'Antrian dilewati tidak ditemukan.');
        }

        $antrian->update([
            'loket_id'     => $loket->id,
            'status'       => 'called',
            'is_announced' => false,
            'dipanggil_at' => now(),
        ]);

        return redirect()->back()->with('success', "Antrian {$antrian->nomor_antrian} dipanggil ulang ke {$loket->nama_loket}.");
    }

    /**
     * Endpoint JSON realtime untuk jumlah & daftar antrian menunggu hari ini.
     */
    public function waitingStats($loketId)
    {
        $loket = AntrianLoket::findOrFail($loketId);

        $waiting = AntrianPanggilan::where('unit_id', $loket->unit_id)
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'asc')
            ->pluck('nomor_antrian');

        $hasCalled = AntrianPanggilan::where('loket_id', $loket->id)
            ->where('status', 'called')
            ->whereDate('created_at', today())
            ->exists();

        return response()->json([
            'count'      => $waiting->count(),
            'next'       => $waiting->take(5)->values(),
            'has_called' => $hasCalled,
        ]);
    }
}


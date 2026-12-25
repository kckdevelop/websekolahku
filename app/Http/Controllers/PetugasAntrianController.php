<?php

namespace App\Http\Controllers;

use App\Models\AntrianLogPanggilan;
use App\Models\AntrianLoket;
use App\Models\AntrianPanggilan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PetugasAntrianController extends Controller
{
    /**
     * Ambil daftar loket aktif yang boleh diakses oleh user saat ini.
     * - Role 'petugas': hanya loket yang ditugaskan padanya; jika belum ada penugasan, hanya loket umum (user_id null).
     * - Role admin / admin_pendaftaran / super_admin: semua loket aktif.
     */
    public static function getAccessibleLokets(?User $user): Collection
    {
        $allLokets = AntrianLoket::with(['unit', 'user'])
            ->where('status', 'aktif')
            ->whereHas('unit', fn ($q) => $q->where('status', 'aktif'))
            ->orderBy('id')
            ->get();

        if ($user && $user->role === 'petugas') {
            $assigned = $allLokets->where('user_id', $user->id)->values();
            if ($assigned->isNotEmpty()) {
                return $assigned;
            }

            return $allLokets->whereNull('user_id')->values();
        }

        return $allLokets;
    }

    /**
     * Pastikan loket aktif dan user saat ini berhak mengoperasikannya.
     */
    private function authorizeLoket($loketId): AntrianLoket
    {
        $loket = AntrianLoket::with(['unit', 'user'])->findOrFail($loketId);

        if ($loket->status !== 'aktif' || !$loket->unit || $loket->unit->status !== 'aktif') {
            abort(403, 'Loket atau unit layanan sedang non-aktif.');
        }

        $accessible = self::getAccessibleLokets(auth()->user());
        if (!$accessible->contains('id', $loket->id)) {
            abort(403, 'Anda tidak memiliki akses ke loket ini.');
        }

        return $loket;
    }

    /**
     * Redirect kembali ke halaman sebelumnya sambil mempertahankan parameter loket_id
     * agar tiap tab/loket tetap terisolasi dan tidak tertukar.
     */
    private function redirectWithLoket(int $loketId)
    {
        $previous = url()->previous();
        $parsed = parse_url($previous);
        $query = [];
        if (!empty($parsed['query'])) {
            parse_str($parsed['query'], $query);
        }
        $query['loket_id'] = $loketId;

        $base = ($parsed['scheme'] ?? 'http') . '://' . ($parsed['host'] ?? request()->getHost());
        if (!empty($parsed['port'])) {
            $base .= ':' . $parsed['port'];
        }
        $path = $parsed['path'] ?? '/';
        $target = $base . $path . '?' . http_build_query($query);

        return redirect()->to($target);
    }

    /**
     * Ambil konteks loket & status antrian aktif (dipakai di halaman antrian & widget daftar pendaftar).
     */
    public static function getLoketContext(Request $request): array
    {
        $user = auth()->user();
        $lokets = self::getAccessibleLokets($user);
        $hasAnyActiveLoket = AntrianLoket::where('status', 'aktif')
            ->whereHas('unit', fn ($q) => $q->where('status', 'aktif'))
            ->exists();

        $sessionKey = 'petugas_antrian_loket_id_' . ($user?->id ?? 'guest');

        $loket = null;
        if ($request->filled('loket_id')) {
            $loket = $lokets->firstWhere('id', (int) $request->loket_id);
        } elseif (session($sessionKey)) {
            $loket = $lokets->firstWhere('id', (int) session($sessionKey));
        }

        if (!$loket && $lokets->isNotEmpty()) {
            $loket = $lokets->first();
        }

        if ($loket) {
            session([$sessionKey => $loket->id]);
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
            'hasAnyActiveLoket',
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
     * Panggil antrian berikutnya untuk loket ini (menggunakan transaksi & row lock agar tidak bentrok antar loket).
     */
    public function panggil($loketId)
    {
        $loket = $this->authorizeLoket($loketId);

        $result = DB::transaction(function () use ($loket) {
            $sedangDipanggil = AntrianPanggilan::where('loket_id', $loket->id)
                ->where('status', 'called')
                ->whereDate('created_at', today())
                ->lockForUpdate()
                ->exists();

            if ($sedangDipanggil) {
                return ['error' => 'Selesaikan atau lewati antrian yang sedang dipanggil terlebih dahulu.'];
            }

            $antrian = AntrianPanggilan::where('unit_id', $loket->unit_id)
                ->where('status', 'waiting')
                ->whereDate('created_at', today())
                ->orderBy('created_at', 'asc')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return ['error' => 'Tidak ada antrian menunggu untuk unit ini.'];
            }

            $antrian->update([
                'loket_id'     => $loket->id,
                'status'       => 'called',
                'is_announced' => false,
                'dipanggil_at' => now(),
            ]);

            return ['success' => "Antrian {$antrian->nomor_antrian} dipanggil ke {$loket->nama_loket}."];
        });

        return $this->redirectWithLoket($loket->id)
            ->with(isset($result['error']) ? 'error' : 'success', $result['error'] ?? $result['success']);
    }

    /**
     * Ulangi pemanggilan antrian yang sedang dipanggil pada loket ini.
     */
    public function ulang($loketId)
    {
        $loket = $this->authorizeLoket($loketId);

        $result = DB::transaction(function () use ($loket) {
            $antrian = AntrianPanggilan::where('loket_id', $loket->id)
                ->where('status', 'called')
                ->whereDate('created_at', today())
                ->orderBy('dipanggil_at', 'desc')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return ['error' => 'Tidak ada antrian yang sedang dipanggil.'];
            }

            $antrian->update([
                'is_announced' => false,
                'dipanggil_at' => now(),
            ]);

            return ['success' => "Memanggil ulang antrian {$antrian->nomor_antrian}."];
        });

        return $this->redirectWithLoket($loket->id)
            ->with(isset($result['error']) ? 'error' : 'success', $result['error'] ?? $result['success']);
    }

    /**
     * Proses antrian yang sedang dipanggil (catat ke log & tandai selesai).
     */
    public function proses($loketId)
    {
        $loket = $this->authorizeLoket($loketId);

        $result = DB::transaction(function () use ($loket) {
            $antrian = AntrianPanggilan::where('loket_id', $loket->id)
                ->where('status', 'called')
                ->whereDate('created_at', today())
                ->orderBy('dipanggil_at', 'desc')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return ['error' => 'Tidak ada antrian yang sedang dipanggil.'];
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

            return ['success' => "Antrian {$antrian->nomor_antrian} sedang/telah diproses."];
        });

        return $this->redirectWithLoket($loket->id)
            ->with(isset($result['error']) ? 'error' : 'success', $result['error'] ?? $result['success']);
    }

    /**
     * Lewati antrian yang sedang dipanggil pada loket ini.
     */
    public function lewati($loketId)
    {
        $loket = $this->authorizeLoket($loketId);

        $result = DB::transaction(function () use ($loket) {
            $antrian = AntrianPanggilan::where('loket_id', $loket->id)
                ->where('status', 'called')
                ->whereDate('created_at', today())
                ->orderBy('dipanggil_at', 'desc')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return ['error' => 'Tidak ada antrian untuk dilewati.'];
            }

            $antrian->update([
                'status'       => 'skipped',
                'loket_id'     => null,
                'dipanggil_at' => null,
                'is_announced' => false,
            ]);

            return ['success' => "Antrian {$antrian->nomor_antrian} dilewati."];
        });

        return $this->redirectWithLoket($loket->id)
            ->with(isset($result['error']) ? 'error' : 'success', $result['error'] ?? $result['success']);
    }

    /**
     * Panggil ulang antrian dari daftar dilewati ke loket ini.
     */
    public function panggilUlang(Request $request, $loketId)
    {
        $request->validate(['id' => 'required|integer']);

        $loket = $this->authorizeLoket($loketId);

        $result = DB::transaction(function () use ($request, $loket) {
            $sedangDipanggil = AntrianPanggilan::where('loket_id', $loket->id)
                ->where('status', 'called')
                ->whereDate('created_at', today())
                ->lockForUpdate()
                ->exists();

            if ($sedangDipanggil) {
                return ['error' => 'Selesaikan atau lewati antrian yang sedang dipanggil terlebih dahulu.'];
            }

            $antrian = AntrianPanggilan::where('id', $request->id)
                ->where('unit_id', $loket->unit_id)
                ->where('status', 'skipped')
                ->lockForUpdate()
                ->first();

            if (!$antrian) {
                return ['error' => 'Antrian dilewati tidak ditemukan atau sudah dipanggil loket lain.'];
            }

            $antrian->update([
                'loket_id'     => $loket->id,
                'status'       => 'called',
                'is_announced' => false,
                'dipanggil_at' => now(),
            ]);

            return ['success' => "Antrian {$antrian->nomor_antrian} dipanggil ulang ke {$loket->nama_loket}."];
        });

        return $this->redirectWithLoket($loket->id)
            ->with(isset($result['error']) ? 'error' : 'success', $result['error'] ?? $result['success']);
    }

    /**
     * Endpoint JSON realtime untuk jumlah & daftar antrian menunggu hari ini pada loket ini.
     */
    public function waitingStats($loketId)
    {
        $loket = $this->authorizeLoket($loketId);

        $waiting = AntrianPanggilan::where('unit_id', $loket->unit_id)
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'asc')
            ->pluck('nomor_antrian');

        $called = AntrianPanggilan::where('loket_id', $loket->id)
            ->where('status', 'called')
            ->whereDate('created_at', today())
            ->orderBy('dipanggil_at', 'desc')
            ->first();

        return response()->json([
            'count'         => $waiting->count(),
            'next'          => $waiting->take(5)->values(),
            'has_called'    => (bool) $called,
            'called_number' => $called?->nomor_antrian,
            'called_at'     => $called?->dipanggil_at?->format('H:i:s'),
        ]);
    }
}

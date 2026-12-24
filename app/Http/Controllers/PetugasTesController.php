<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\SoalMatematika;
use App\Models\SpmbGelombang;
use Illuminate\Http\Request;

class PetugasTesController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::query()
            ->whereNotNull('verified_at')
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_daftar', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%");
            });
        }

        if ($request->filter === 'belum') {
            $query->where(function ($q) {
                $q->whereNull('gaya_belajar_verified_at')
                  ->orWhereNull('matematika_verified_at');
            });
        } elseif ($request->filter === 'gaya_belajar') {
            $query->whereNotNull('gaya_belajar_verified_at')
                  ->whereNull('matematika_verified_at');
        } elseif ($request->filter === 'sudah') {
            $query->whereNotNull('gaya_belajar_verified_at')
                  ->whereNotNull('matematika_verified_at');
        }

        $perPage = (int) $request->input('per_page', 20);
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }

        $pendaftarans = $query->paginate($perPage)->withQueryString();

        $totalAll = Pendaftaran::whereNotNull('verified_at')->count();
        $totalSudah = Pendaftaran::whereNotNull('verified_at')
            ->whereNotNull('gaya_belajar_verified_at')
            ->whereNotNull('matematika_verified_at')
            ->count();
        $totalBelum = $totalAll - $totalSudah;

        if ($request->ajax()) {
            return view('petugas.tes.table', compact('pendaftarans'))->render();
        }

        return view('petugas.tes.index', compact('pendaftarans', 'totalAll', 'totalBelum', 'totalSudah'));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        $soalDetail = [];
        $jawabanSiswa = is_array($pendaftaran->matematika_jawaban) ? $pendaftaran->matematika_jawaban : [];

        if (!empty($jawabanSiswa)) {
            if (SoalMatematika::count() > 0) {
                $soalList = SoalMatematika::orderBy('urutan')->orderBy('id')->get();
                foreach ($soalList as $index => $soal) {
                    if (array_key_exists($soal->id, $jawabanSiswa) || array_key_exists((string) $soal->id, $jawabanSiswa)) {
                        $jawab = strtoupper((string) ($jawabanSiswa[$soal->id] ?? $jawabanSiswa[(string) $soal->id] ?? ''));
                        $kunci = strtoupper((string) $soal->kunci);
                        $soalDetail[] = [
                            'nomor'      => $index + 1,
                            'pertanyaan' => $soal->pertanyaan,
                            'jawaban'    => $jawab,
                            'kunci'      => $kunci,
                            'benar'      => $jawab === $kunci,
                        ];
                    }
                }
            } else {
                foreach (config('tes_matematika.soal', []) as $index => $soal) {
                    $id = $soal['id'];
                    if (array_key_exists($id, $jawabanSiswa) || array_key_exists((string) $id, $jawabanSiswa)) {
                        $jawab = strtoupper((string) ($jawabanSiswa[$id] ?? $jawabanSiswa[(string) $id] ?? ''));
                        $kunci = strtoupper((string) $soal['kunci']);
                        $soalDetail[] = [
                            'nomor'      => $index + 1,
                            'pertanyaan' => $soal['pertanyaan'],
                            'jawaban'    => $jawab,
                            'kunci'      => $kunci,
                            'benar'      => $jawab === $kunci,
                        ];
                    }
                }
            }
        }

        $defaultTotalSoal = SoalMatematika::aktif()->count();
        if ($defaultTotalSoal === 0) {
            $defaultTotalSoal = count(config('tes_matematika.soal', []));
        }

        return view('petugas.tes.show', compact('pendaftaran', 'soalDetail', 'defaultTotalSoal'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'gaya_belajar_tipe'        => 'nullable|in:visual,auditori,kinestetik',
            'gaya_belajar_minat_bakat' => 'nullable|string|max:255',
            'gaya_belajar_catatan'     => 'nullable|string',
            'matematika_benar'         => 'nullable|integer|min:0',
            'matematika_total'         => 'nullable|integer|min:1',
            'matematika_skor'          => 'nullable|integer|min:0|max:100',
        ], [
            'gaya_belajar_tipe.in'       => 'Tipe gaya belajar tidak valid.',
            'matematika_skor.integer'    => 'Skor matematika harus berupa angka bulat.',
            'matematika_skor.min'        => 'Skor matematika minimal 0.',
            'matematika_skor.max'        => 'Skor matematika maksimal 100.',
            'matematika_benar.integer'   => 'Jumlah benar harus berupa angka bulat.',
            'matematika_total.integer'   => 'Total soal harus berupa angka bulat.',
        ]);

        if (
            $request->filled('matematika_benar') &&
            $request->filled('matematika_total') &&
            (int) $request->matematika_benar > (int) $request->matematika_total
        ) {
            return back()
                ->withErrors(['matematika_benar' => 'Jumlah jawaban benar tidak boleh melebihi total soal.'])
                ->withInput();
        }

        $updateData = [];

        if ($request->filled('gaya_belajar_tipe')) {
            $updateData['gaya_belajar_tipe']        = $request->gaya_belajar_tipe;
            $updateData['gaya_belajar_minat_bakat'] = $request->gaya_belajar_minat_bakat;
            $updateData['gaya_belajar_catatan']     = $request->gaya_belajar_catatan;
            $updateData['gaya_belajar_petugas']     = $pendaftaran->gaya_belajar_petugas ?: auth()->user()->name;
            $updateData['gaya_belajar_verified_at'] = $pendaftaran->gaya_belajar_verified_at ?? now();
        } else {
            if ($request->has('gaya_belajar_minat_bakat')) {
                $updateData['gaya_belajar_minat_bakat'] = $request->gaya_belajar_minat_bakat;
            }
            if ($request->has('gaya_belajar_catatan')) {
                $updateData['gaya_belajar_catatan'] = $request->gaya_belajar_catatan;
            }
        }

        if ($request->filled('matematika_benar') && $request->filled('matematika_total')) {
            $benar = (int) $request->matematika_benar;
            $total = (int) $request->matematika_total;
            $skor  = $request->filled('matematika_skor')
                ? (int) $request->matematika_skor
                : (int) round(($benar / $total) * 100);

            $updateData['matematika_benar']       = $benar;
            $updateData['matematika_total']       = $total;
            $updateData['matematika_skor']        = $skor;
            $updateData['matematika_verified_at'] = $pendaftaran->matematika_verified_at ?? now();
        } elseif ($request->filled('matematika_skor')) {
            $updateData['matematika_skor']        = (int) $request->matematika_skor;
            $updateData['matematika_verified_at'] = $pendaftaran->matematika_verified_at ?? now();
        }

        if (!empty($updateData)) {
            $pendaftaran->update($updateData);
        }

        return redirect()->route('petugas.tes.show', $pendaftaran->id)
            ->with('success', 'Data Tes Gaya Belajar & Matematika Dasar ' . $pendaftaran->nama_lengkap . ' berhasil disimpan.');
    }

    public function reset(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'jenis' => 'required|in:gaya_belajar,matematika,semua',
        ]);

        if (in_array($request->jenis, ['gaya_belajar', 'semua'])) {
            $pendaftaran->update([
                'gaya_belajar_tipe'              => null,
                'gaya_belajar_minat_bakat'       => null,
                'gaya_belajar_catatan'           => null,
                'gaya_belajar_petugas'           => null,
                'gaya_belajar_verified_at'       => null,
                'alasan_memilih_jurusan'         => null,
                'alasan_memilih_jurusan_lainnya' => null,
                'pemantapan_minat'               => null,
            ]);
        }

        if (in_array($request->jenis, ['matematika', 'semua'])) {
            $pendaftaran->update([
                'matematika_skor'        => null,
                'matematika_benar'       => null,
                'matematika_total'       => null,
                'matematika_jawaban'     => null,
                'matematika_verified_at' => null,
            ]);
        }

        $label = match ($request->jenis) {
            'gaya_belajar' => 'Tes Gaya Belajar',
            'matematika'   => 'Tes Matematika Dasar',
            default        => 'Tes Gaya Belajar & Matematika Dasar',
        };

        return redirect()->route('petugas.tes.show', $pendaftaran->id)
            ->with('success', $label . ' untuk ' . $pendaftaran->nama_lengkap . ' telah direset. Siswa dapat mengerjakan ulang.');
    }

    public function laporan(Request $request)
    {
        $query = Pendaftaran::query()
            ->whereNotNull('verified_at')
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_daftar', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%");
            });
        }

        if ($request->filled('gelombang')) {
            $query->where('gelombang', $request->gelombang);
        }

        if ($request->filled('gaya_belajar_tipe')) {
            $query->where('gaya_belajar_tipe', $request->gaya_belajar_tipe);
        }

        if ($request->filled('status')) {
            if ($request->status === 'sudah') {
                $query->whereNotNull('gaya_belajar_verified_at')
                      ->whereNotNull('matematika_verified_at');
            } elseif ($request->status === 'gaya_belajar') {
                $query->whereNotNull('gaya_belajar_verified_at')
                      ->whereNull('matematika_verified_at');
            } else {
                $query->where(function ($q) {
                    $q->whereNull('gaya_belajar_verified_at')
                      ->orWhereNull('matematika_verified_at');
                });
            }
        }

        $pendaftarans = $query->get();
        $gelombangs = SpmbGelombang::orderBy('tanggal_mulai', 'asc')->get();

        $totalAll = Pendaftaran::whereNotNull('verified_at')->count();
        $totalSudah = Pendaftaran::whereNotNull('verified_at')
            ->whereNotNull('gaya_belajar_verified_at')
            ->whereNotNull('matematika_verified_at')
            ->count();
        $totalBelum = $totalAll - $totalSudah;

        return view('petugas.tes.laporan', compact(
            'pendaftarans', 'gelombangs', 'totalAll', 'totalBelum', 'totalSudah'
        ));
    }
}


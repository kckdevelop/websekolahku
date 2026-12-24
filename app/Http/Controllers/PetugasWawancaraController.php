<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\SpmbGelombang;
use Illuminate\Http\Request;

class PetugasWawancaraController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::with('petugasWawancara')
            ->whereNotNull('verified_at')
            ->whereNotNull('wawancara_verified_at')
            ->orderBy('wawancara_verified_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_daftar', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%");
            });
        }

        if (in_array($request->filter, ['diterima', 'ditolak'])) {
            $query->where('status', $request->filter);
        }

        $perPage = $request->input('per_page', 20);
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }

        $pendaftarans = $query->paginate($perPage)->withQueryString();

        $totalAll = Pendaftaran::whereNotNull('verified_at')
            ->whereNotNull('kesehatan_verified_at')
            ->count();
        $totalBelum = Pendaftaran::whereNotNull('verified_at')
            ->whereNotNull('kesehatan_verified_at')
            ->where(function($q) {
                $q->whereNull('gaya_belajar_verified_at')
                  ->orWhereNull('wawancara_verified_at');
            })
            ->count();
        $totalSudah = Pendaftaran::whereNotNull('verified_at')
            ->whereNotNull('wawancara_verified_at')
            ->count();

        if ($request->ajax()) {
            return view('petugas.wawancara.table', compact('pendaftarans'))->render();
        }

        $calonBelumWawancara = Pendaftaran::query()
            ->whereNotNull('verified_at')
            ->whereNull('wawancara_verified_at')
            ->orderBy('created_at', 'desc')
            ->get(['id', 'no_daftar', 'nama_lengkap', 'asal_sekolah', 'kesehatan_verified_at', 'gaya_belajar_verified_at', 'wawancara_verified_at']);

        return view('petugas.wawancara.index', compact('pendaftarans', 'totalAll', 'totalBelum', 'totalSudah', 'calonBelumWawancara'));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        // Ambil gelombang sesuai kode di nomor pendaftaran (MSBxx-WW-xxx)
        $gelombangAktif = $this->getGelombangFromNoDaftar($pendaftaran->no_daftar);
        // Ambil daftar petugas pewawancara aktif (atau yang sedang terhubung)
        $pewawancaras = \App\Models\PetugasWawancara::where('aktif', true)
            ->orWhere('id', $pendaftaran->petugas_wawancara_id)
            ->orderBy('nama')
            ->get();
        return view('petugas.wawancara.show', compact('pendaftaran', 'gelombangAktif', 'pewawancaras'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            // Pewawancara
            'petugas_wawancara_id'       => 'required|exists:petugas_wawancaras,id',

            // Gaya Belajar & Minat
            'gaya_belajar_tipe'          => 'nullable|in:visual,auditori,kinestetik',
            'gaya_belajar_minat_bakat'   => 'nullable|string',
            'gaya_belajar_catatan'       => 'nullable|string',

            // Wawancara Minat Bakat (Section B)
            'sumber_informasi'             => 'nullable|array',
            'sumber_informasi.*'           => 'string|in:Promosi,Teman,Orang Tua,Lainnya',
            'sumber_informasi_lainnya'     => 'nullable|string|max:255',

            'btaq_status'                  => 'required|in:ya,tidak',
            'btaq_kolom'                   => 'nullable|in:1,2,3,4,5,6',
            'btaq_catatan'                 => 'nullable|string|max:500',

            'bacaan_sholat_status'         => 'required|in:ya,tidak',
            'bacaan_sholat_tarjih'         => 'required|in:ya,tidak',
            'bacaan_sholat_lancar'         => 'required|in:ya,tidak',
            'bacaan_sholat_catatan'        => 'nullable|string|max:500',

            'prestasi_non_akademik_status'  => 'required|in:ya,tidak',
            'prestasi_non_akademik_bidang'  => 'nullable|array',
            'prestasi_non_akademik_bidang.*'=> 'string|in:Seni,Olahraga,Agama',
            'prestasi_non_akademik_catatan' => 'nullable|string|max:500',

            'kerapihan_status'             => 'required|in:ya,tidak',
            'kerapihan_aspek'              => 'nullable|array',
            'kerapihan_aspek.*'            => 'string|in:Rambut,Pakaian',
            'kerapihan_catatan'            => 'nullable|string|max:500',

            'motivasi_status'              => 'required|in:ya,tidak',
            'motivasi_catatan'             => 'nullable|string|max:500',

            'prestasi_akademik_status'     => 'required|in:ya,tidak',
            'prestasi_akademik_catatan'    => 'nullable|string|max:500',

            'wawancara_catatan'            => 'nullable|string',

            // Penerimaan Jurusan & Status Kelulusan
            'diterima_di_jurusan'          => 'required|string',
            'status'                       => 'required|in:diterima,ditolak',

            // Penetapan Biaya
            'biaya_spp'             => 'required|numeric|min:0',
            'biaya_dana_awal_tahun' => 'required|numeric|min:0',
            'biaya_infaq'           => 'required|numeric|min:0',
            'status_yatim_piatu'    => 'required|in:normal,yatim,piatu,yatim_piatu',
        ], [
            'petugas_wawancara_id.required'         => 'Petugas pewawancara wajib dipilih.',
            'petugas_wawancara_id.exists'           => 'Petugas pewawancara tidak valid.',
            'btaq_status.required'                  => 'Hasil Tes BTAQ-IQRO\' wajib dipilih (Ya/Tidak).',
            'bacaan_sholat_status.required'         => 'Status Bacaan Sholat wajib dipilih (Ya/Tidak).',
            'bacaan_sholat_tarjih.required'         => 'Kesesuaian Tarjih Bacaan Sholat wajib dipilih (Ya/Tidak).',
            'bacaan_sholat_lancar.required'         => 'Kelancaran Bacaan Sholat wajib dipilih (Ya/Tidak).',
            'prestasi_non_akademik_status.required' => 'Status Prestasi Non Akademik wajib dipilih (Ya/Tidak).',
            'kerapihan_status.required'             => 'Status Kerapihan & Penampilan wajib dipilih (Ya/Tidak).',
            'motivasi_status.required'              => 'Status Motivasi Masuk SMK wajib dipilih (Ya/Tidak).',
            'prestasi_akademik_status.required'     => 'Status Prestasi Akademik wajib dipilih (Ya/Tidak).',
            'biaya_spp.required'                    => 'Nominal SPP wajib diisi.',
            'biaya_dana_awal_tahun.required'        => 'Nominal dana awal tahun wajib diisi.',
            'biaya_infaq.required'                  => 'Nominal infaq wajib diisi.',
            'diterima_di_jurusan.required'          => 'Status jurusan yang diterima wajib diisi.',
            'status.required'                       => 'Status kelulusan siswa wajib dipilih.',
            'status.in'                             => 'Status kelulusan siswa tidak valid.',
            'status_yatim_piatu.required'           => 'Status yatim piatu wajib diisi.',
            'status_yatim_piatu.in'                 => 'Status yatim piatu tidak valid.',
        ]);

        $biayaSpp           = (float) $request->biaya_spp;
        $biayaDanaAwalTahun = (float) $request->biaya_dana_awal_tahun;
        $biayaInfaq         = (float) $request->biaya_infaq;

        if ($request->status_yatim_piatu === 'yatim') {
            $biayaSpp = 0;
        } elseif ($request->status_yatim_piatu === 'yatim_piatu') {
            $biayaInfaq = 0;
        }

        // Ambil potongan dari gelombang yang sesuai dengan nomor pendaftaran siswa
        $gelombangSiswa     = $this->getGelombangFromNoDaftar($pendaftaran->no_daftar);
        $biayaPotongan      = $gelombangSiswa ? (float) $gelombangSiswa->potongan_subsidi : 0;

        $totalTagihan       = max(0, $biayaDanaAwalTahun + $biayaInfaq - $biayaPotongan);

        $wawancaraVerifiedAt = now();
        $noDaftarLast3 = substr($pendaftaran->no_daftar, -3);
        $nomorPembayaran = $wawancaraVerifiedAt->format('Ymd') . $noDaftarLast3;

        $wawancaraDetail = [
            'sumber_informasi' => $request->input('sumber_informasi', []),
            'sumber_informasi_lainnya' => $request->input('sumber_informasi_lainnya'),
            'btaq_iqro' => [
                'status'  => $request->btaq_status,
                'kolom'   => $request->btaq_kolom,
                'catatan' => $request->btaq_catatan,
            ],
            'bacaan_sholat' => [
                'status'        => $request->bacaan_sholat_status,
                'sesuai_tarjih' => $request->bacaan_sholat_tarjih,
                'lancar'        => $request->bacaan_sholat_lancar,
                'catatan'       => $request->bacaan_sholat_catatan,
            ],
            'prestasi_non_akademik' => [
                'status'  => $request->prestasi_non_akademik_status,
                'bidang'  => $request->input('prestasi_non_akademik_bidang', []),
                'catatan' => $request->prestasi_non_akademik_catatan,
            ],
            'kerapihan_penampilan' => [
                'status'  => $request->kerapihan_status,
                'aspek'   => $request->input('kerapihan_aspek', []),
                'catatan' => $request->kerapihan_catatan,
            ],
            'motivasi_smk' => [
                'status'  => $request->motivasi_status,
                'catatan' => $request->motivasi_catatan,
            ],
            'prestasi_akademik' => [
                'status'  => $request->prestasi_akademik_status,
                'catatan' => $request->prestasi_akademik_catatan,
            ],
        ];

        // Ringkasan teks agar kompatibel dengan tabel dashboard, laporan, dan ekspor
        $btaqSummary = $request->btaq_status === 'ya' ? 'Ya' : 'Tidak';
        if ($request->filled('btaq_kolom')) {
            $btaqSummary .= ' (Kolom ' . $request->btaq_kolom . ')';
        }
        if ($request->filled('btaq_catatan')) {
            $btaqSummary .= ' - ' . $request->btaq_catatan;
        }

        $sholatSummary = ($request->bacaan_sholat_status === 'ya' ? 'Ya' : 'Tidak')
            . ' (Tarjih: ' . ucfirst($request->bacaan_sholat_tarjih)
            . ', Lancar: ' . ucfirst($request->bacaan_sholat_lancar) . ')';

        $kerapihanText = 'Kerapihan: ' . ($request->kerapihan_status === 'ya' ? 'Ya' : 'Tidak');
        if ($request->filled('kerapihan_aspek')) {
            $kerapihanText .= ' [' . implode(', ', $request->input('kerapihan_aspek', [])) . ']';
        }
        $motivasiText = 'Motivasi: ' . ($request->motivasi_status === 'ya' ? 'Ya' : 'Tidak');
        $kepribadianSummary = $kerapihanText . ' | ' . $motivasiText;

        $pendaftaran->update([
            'nomor_pembayaran'             => $nomorPembayaran,
            'petugas_wawancara_id'         => $request->petugas_wawancara_id,

            'gaya_belajar_tipe'            => $request->gaya_belajar_tipe,
            'gaya_belajar_minat_bakat'     => $request->gaya_belajar_minat_bakat,
            'gaya_belajar_catatan'         => $request->gaya_belajar_catatan,
            'gaya_belajar_petugas'         => auth()->user()->name,
            'gaya_belajar_verified_at'     => $wawancaraVerifiedAt,

            'wawancara_baca_tulis_alquran' => $btaqSummary,
            'wawancara_solat_fardhu'       => $sholatSummary,
            'wawancara_kepribadian'        => $kepribadianSummary,
            'wawancara_catatan'            => $request->wawancara_catatan,
            'wawancara_detail'             => $wawancaraDetail,
            'wawancara_petugas'            => auth()->user()->name,
            'wawancara_verified_at'        => $wawancaraVerifiedAt,

            'diterima_di_jurusan'          => $request->diterima_di_jurusan,
            'status'                       => $request->status,
            'status_yatim_piatu'           => $request->status_yatim_piatu,

            'biaya_spp'             => $biayaSpp,
            'biaya_dana_awal_tahun' => $biayaDanaAwalTahun,
            'biaya_infaq'           => $biayaInfaq,
            'biaya_potongan'        => $biayaPotongan,
            'total_tagihan'         => $totalTagihan,
            'biaya_petugas'         => auth()->user()->name,
            'biaya_verified_at'     => $wawancaraVerifiedAt,
        ]);

        return redirect()->route('petugas.wawancara.dashboard')
            ->with('success', 'Data Wawancara & Biaya Siswa ' . $pendaftaran->nama_lengkap . ' berhasil disimpan!');
    }

    /**
     * Cari SpmbGelombang yang sesuai dengan kode gelombang di nomor pendaftaran.
     * Format no_daftar: MSBxx-WW-NNN (contoh: MSB26-01-001)
     * Prioritas: kolom kode_gelombang → fallback ke pencocokan nama → gelombang aktif.
     */
    private function getGelombangFromNoDaftar(string $noDaftar): ?SpmbGelombang
    {
        // Ekstrak kode gelombang (WW) dari format MSBxx-WW-NNN
        if (preg_match('/^MSB\d{2}-(\d{2})-/', strtoupper($noDaftar), $matches)) {
            $waveNumber = (int) $matches[1]; // mis. 1, 2, 3

            // Cara 1: langsung cocokkan kolom kode_gelombang (akurat & efisien)
            $gelombang = SpmbGelombang::where('kode_gelombang', $waveNumber)->first();
            if ($gelombang) {
                return $gelombang;
            }

            // Cara 2: fallback — cocokkan via nama_gelombang (untuk data lama sebelum ada kode_gelombang)
            $gelombang = SpmbGelombang::get()->first(function ($g) use ($waveNumber) {
                $nama = strtolower(trim($g->nama_gelombang));
                // Coba ekstrak angka dari nama gelombang
                if (preg_match('/\d+/', $nama, $m)) {
                    return (int) $m[0] === $waveNumber;
                }
                // Coba deteksi angka romawi
                $romanMap = ['i' => 1, 'ii' => 2, 'iii' => 3, 'iv' => 4, 'v' => 5];
                foreach ($romanMap as $roman => $num) {
                    if ($num === $waveNumber && preg_match('/\b' . $roman . '\b/', $nama)) {
                        return true;
                    }
                }
                return false;
            });

            if ($gelombang) {
                return $gelombang;
            }
        }

        // Fallback: ambil gelombang aktif
        return SpmbGelombang::where('is_aktif', true)->first();
    }

    public function laporan(Request $request)
    {
        $query = Pendaftaran::query()
            ->whereNotNull('verified_at')
            ->whereNotNull('kesehatan_verified_at')
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_daftar', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        if ($request->filled('gelombang')) {
            $query->where('gelombang', $request->gelombang);
        }

        if ($request->filled('status')) {
            if ($request->status === 'sudah') {
                $query->whereNotNull('gaya_belajar_verified_at')
                      ->whereNotNull('wawancara_verified_at');
            } else {
                $query->where(function($q) {
                    $q->whereNull('gaya_belajar_verified_at')
                      ->orWhereNull('wawancara_verified_at');
                });
            }
        }

        $pendaftarans = $query->get();
        $gelombangs = SpmbGelombang::orderBy('tanggal_mulai', 'asc')->get();

        $totalAll = Pendaftaran::whereNotNull('verified_at')
            ->whereNotNull('kesehatan_verified_at')
            ->count();
        $totalBelum = Pendaftaran::whereNotNull('verified_at')
            ->whereNotNull('kesehatan_verified_at')
            ->where(function($q) {
                $q->whereNull('gaya_belajar_verified_at')
                  ->orWhereNull('wawancara_verified_at');
            })
            ->count();
        $totalSudah = Pendaftaran::whereNotNull('verified_at')
            ->whereNotNull('kesehatan_verified_at')
            ->whereNotNull('gaya_belajar_verified_at')
            ->whereNotNull('wawancara_verified_at')
            ->count();

        return view('petugas.wawancara.laporan', compact(
            'pendaftarans', 'gelombangs', 'totalAll', 'totalBelum', 'totalSudah'
        ));
    }
}

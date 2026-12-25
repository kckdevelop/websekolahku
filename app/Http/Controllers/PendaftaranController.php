<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\SoalMatematika;
use App\Models\SiswaAkun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    // ──────────────────────────────────────────────
    // LANDING PAGE SPMB
    // ──────────────────────────────────────────────

    public function showSpmb()
    {
        $siswaId = session('siswa_akun_id');
        $siswa = null;
        if ($siswaId) {
            $siswa = SiswaAkun::find($siswaId);
        }

        $gelombangs = \App\Models\SpmbGelombang::orderBy('tanggal_mulai', 'asc')->get();
        $spmbContent = \App\Models\SpmbPageContent::getSingle();
        return view('pages.informasi.spmb', compact('gelombangs', 'spmbContent', 'siswa'));
    }

    public function showDaftar()
    {
        return redirect()->route('spmb.daftar', [], 301);
    }

    // ──────────────────────────────────────────────
    // MULTI-STEP FORMULIR
    // ──────────────────────────────────────────────

    public function showFormulir(int $step = 1)
    {
        $siswaId = session('siswa_akun_id');
        $siswa   = SiswaAkun::findOrFail($siswaId);

        // Cek apakah sudah daftar
        if ($siswa->pendaftaran) {
            return redirect()->route('spmb.sukses', $siswa->pendaftaran->id);
        }

        if ($step < 1 || $step > 5) {
            $step = 1;
        }

        // Ambil data form yang sudah tersimpan di session
        $formData = session('spmb_form_data', []);

        if ($step > 1) {
            $missingStep = $this->findIncompleteStep($formData, $step - 1);
            if ($missingStep !== null) {
                return redirect()->route('spmb.formulir', $missingStep)
                    ->withErrors(['form' => "Silakan lengkapi data Tahap {$missingStep} terlebih dahulu sebelum melanjutkan."]);
            }
        }

        $gelombangs = \App\Models\SpmbGelombang::orderBy('tanggal_mulai', 'asc')->get();

        return view('pages.spmb.formulir', compact('step', 'formData', 'siswa', 'gelombangs'));
    }

    public function simpanStep(Request $request, int $step)
    {
        // Validasi per step
        $rules = $this->getValidationRules($step, $request);
        $request->validate($rules['rules'], $rules['messages'] ?? []);

        // Simpan data step ke session (jangan masukkan objek UploadedFile ke session)
        $formData = session('spmb_form_data', []);
        $formData = array_merge($formData, $request->except(['_token', '_method', 'foto_akta', 'foto_kk']));

        if ($step === 4) {
            if ($request->hasFile('foto_akta')) {
                if (!empty($formData['foto_akta_path'])) {
                    Storage::disk('public')->delete($formData['foto_akta_path']);
                }
                $formData['foto_akta_path'] = $request->file('foto_akta')->store('pendaftaran/akta', 'public');
            }
            if ($request->hasFile('foto_kk')) {
                if (!empty($formData['foto_kk_path'])) {
                    Storage::disk('public')->delete($formData['foto_kk_path']);
                }
                $formData['foto_kk_path'] = $request->file('foto_kk')->store('pendaftaran/kk', 'public');
            }
        }

        session(['spmb_form_data' => $formData]);

        if ($step < 5) {
            return redirect()->route('spmb.formulir', $step + 1);
        }

        // Step 5 — final submit
        return $this->finalStore($request);
    }

    private function findIncompleteStep(array $formData, int $upToStep = 4): ?int
    {
        $requiredByStep = [
            1 => ['nama_lengkap', 'tempat_lahir', 'tgl', 'bulan', 'tahun', 'jenkel', 'agama', 'asal_sekolah'],
            2 => ['nama_ayah', 'pekerjaan_ayah', 'no_hp_ortu'],
            3 => ['rt_asal', 'desa_asal', 'kecamatan_asal', 'kabupaten_asal', 'provinsi_asal', 'rt_tinggal', 'desa_tinggal', 'kecamatan_tinggal', 'kabupaten_tinggal', 'provinsi_tinggal'],
            4 => ['pil1', 'pil2', 'pil3', 'gelombang_id'],
        ];

        for ($s = 1; $s <= $upToStep; $s++) {
            foreach ($requiredByStep[$s] ?? [] as $field) {
                $val = $formData[$field] ?? null;
                if ($val === null || $val === '') {
                    return $s;
                }
            }
        }

        return null;
    }

    private function finalStore(Request $request)
    {
        $siswaId  = session('siswa_akun_id');
        $siswa    = SiswaAkun::findOrFail($siswaId);

        // Cegah double-submit jika pendaftaran sudah dibuat
        if ($siswa->pendaftaran) {
            session()->forget('spmb_form_data');
            return redirect()->route('spmb.sukses', $siswa->pendaftaran->id);
        }

        $formData = session('spmb_form_data', []);

        $missingStep = $this->findIncompleteStep($formData, 4);
        if ($missingStep !== null) {
            return redirect()->route('spmb.formulir', $missingStep)
                ->withErrors(['form' => "Data Tahap {$missingStep} belum lengkap atau sesi telah kedaluwarsa. Silakan lengkapi kembali."]);
        }

        if (($formData['jenkel'] ?? null) === 'P' && ($formData['agama'] ?? null) !== 'islam') {
            return redirect()->route('spmb.formulir', 1)
                ->withErrors(['agama' => 'Untuk jenis kelamin perempuan, agama yang dipilih harus Islam.']);
        }

        $tgl   = (int) $formData['tgl'];
        $bulan = (int) $formData['bulan'];
        $tahun = (int) $formData['tahun'];
        if (!checkdate($bulan, $tgl, $tahun)) {
            return redirect()->route('spmb.formulir', 1)
                ->withErrors(['tgl' => 'Tanggal lahir tidak valid (periksa jumlah hari pada bulan tersebut).']);
        }

        // Format tanggal lahir
        $tanggalLahir = $tahun . '-' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) . '-' . str_pad((string) $tgl, 2, '0', STR_PAD_LEFT);

        // Ambil path berkas yang sudah diunggah di Tahap 4 (atau langsung jika ada di request)
        $fotoAkta = $formData['foto_akta_path'] ?? null;
        $fotoKk   = $formData['foto_kk_path'] ?? null;
        if ($request->hasFile('foto_akta')) {
            $fotoAkta = $request->file('foto_akta')->store('pendaftaran/akta', 'public');
        }
        if ($request->hasFile('foto_kk')) {
            $fotoKk = $request->file('foto_kk')->store('pendaftaran/kk', 'public');
        }

        // Nomor WA siswa dari akun (otomatis diisi)
        $noHpSiswa = $siswa->no_wa;

        $pendaftaran = DB::transaction(function () use ($siswa, $formData, $tanggalLahir, $noHpSiswa, $fotoAkta, $fotoKk) {
            // Generate No Daftar: gunakan gelombang aktif saat ini dengan lock agar tidak bentrok
            $activeWave = \App\Models\SpmbGelombang::getActive();
            if (!$activeWave) {
                return null;
            }

            $gelombangName = $activeWave->nama_gelombang;
            $startYear = date('Y');
            if (preg_match('/^\d{4}/', $activeWave->tahun_ajaran ?? '', $m)) {
                $startYear = $m[0];
            }
            $noDaftar = $activeWave->generateNoDaftar();

            return Pendaftaran::create([
                'siswa_akun_id'    => $siswa->id,
                'no_daftar'        => $noDaftar,
                'tahun_aktif'      => $startYear,
                'gelombang'        => $gelombangName,
                'nama_lengkap'     => strtoupper($formData['nama_lengkap']),
                'tempat_lahir'     => $formData['tempat_lahir'],
                'tanggal_lahir'    => $tanggalLahir,
                'jenis_kelamin'    => $formData['jenkel'],
                'agama'            => $formData['agama'],
                'no_hp_siswa'      => $noHpSiswa,
                'asal_sekolah'     => strtoupper($formData['asal_sekolah']),
                'alamat_sekolah'   => $formData['alamat_sekolah'] ?? null,
                'prestasi'         => $formData['prestasi'] ?? null,
                'nama_ayah'        => strtoupper($formData['nama_ayah'] ?? ''),
                'pekerjaan_ayah'   => $formData['pekerjaan_ayah'] ?? null,
                'nama_ibu'         => strtoupper($formData['nama_ibu'] ?? ''),
                'pekerjaan_ibu'    => $formData['pekerjaan_ibu'] ?? null,
                'no_hp_ortu'       => $formData['no_hp_ortu'],
                'jalan_asal'       => $formData['jalan_asal'] ?? null,
                'dusun_asal'       => $formData['dusun_asal'] ?? null,
                'rt_asal'          => $formData['rt_asal'],
                'rw_asal'          => $formData['rw_asal'] ?? null,
                'desa_asal'        => $formData['desa_asal'],
                'kecamatan_asal'   => $formData['kecamatan_asal'],
                'kabupaten_asal'   => $formData['kabupaten_asal'],
                'provinsi_asal'    => $formData['provinsi_asal'],
                'jalan_tinggal'    => $formData['jalan_tinggal'] ?? null,
                'dusun_tinggal'    => $formData['dusun_tinggal'] ?? null,
                'rt_tinggal'       => $formData['rt_tinggal'],
                'rw_tinggal'       => $formData['rw_tinggal'] ?? null,
                'desa_tinggal'     => $formData['desa_tinggal'],
                'kecamatan_tinggal'=> $formData['kecamatan_tinggal'],
                'kabupaten_tinggal'=> $formData['kabupaten_tinggal'],
                'provinsi_tinggal' => $formData['provinsi_tinggal'],
                'pil1'             => $formData['pil1'],
                'pil2'             => $formData['pil2'],
                'pil3'             => $formData['pil3'],
                'foto_akta'        => $fotoAkta,
                'foto_kk'          => $fotoKk,
                'status'           => 'pending',
            ]);
        });

        if (!$pendaftaran) {
            return redirect()->back()->withErrors(['gelombang' => 'Tidak ada gelombang pendaftaran yang aktif. Hubungi administrator.']);
        }

        // Bersihkan data form dari session
        session()->forget('spmb_form_data');

        return redirect()->route('spmb.sukses', $pendaftaran->id);
    }

    private function getValidationRules(int $step, ?Request $request = null): array
    {
        return match ($step) {
            1 => [
                'rules' => [
                    'nama_lengkap' => 'required|string|max:255',
                    'tempat_lahir' => 'required|string|max:255',
                    'tgl'          => [
                        'required',
                        'numeric',
                        'between:1,31',
                        function ($attribute, $value, $fail) use ($request) {
                            if ($request) {
                                $tgl = (int) $value;
                                $bulan = (int) $request->input('bulan');
                                $tahun = (int) $request->input('tahun');
                                if ($bulan >= 1 && $bulan <= 12 && $tahun >= 1900 && !checkdate($bulan, $tgl, $tahun)) {
                                    $fail('Tanggal lahir tidak valid (periksa jumlah hari pada bulan tersebut).');
                                }
                            }
                        },
                    ],
                    'bulan'        => 'required|numeric|between:1,12',
                    'tahun'        => 'required|numeric|between:2000,2020',
                    'jenkel'       => 'required|in:L,P',
                    'agama'        => [
                        'required',
                        'string',
                        'in:islam,kristen,katolik,hindu,budha',
                        function ($attribute, $value, $fail) use ($request) {
                            if ($request && $request->input('jenkel') === 'P' && $value !== 'islam') {
                                $fail('Untuk jenis kelamin perempuan, agama yang dipilih harus Islam.');
                            }
                        },
                    ],
                    'asal_sekolah' => 'required|string|max:255',
                    'alamat_sekolah' => 'nullable|string',
                    'prestasi'     => 'nullable|string',
                ],
            ],
            2 => [
                'rules' => [
                    'nama_ayah'      => 'required|string|max:255',
                    'pekerjaan_ayah' => 'required|string|max:255',
                    'nama_ibu'       => 'nullable|string|max:255',
                    'pekerjaan_ibu'  => 'nullable|string|max:255',
                    'no_hp_ortu'     => 'required|string|max:20',
                ],
            ],
            3 => [
                'rules' => [
                    'rt_asal'           => 'required|string|max:10',
                    'desa_asal'         => 'required|string|max:255',
                    'kecamatan_asal'    => 'required|string|max:255',
                    'kabupaten_asal'    => 'required|string|max:255',
                    'provinsi_asal'     => 'required|string|max:255',
                    'rt_tinggal'        => 'required|string|max:10',
                    'desa_tinggal'      => 'required|string|max:255',
                    'kecamatan_tinggal' => 'required|string|max:255',
                    'kabupaten_tinggal' => 'required|string|max:255',
                    'provinsi_tinggal'  => 'required|string|max:255',
                ],
            ],
            4 => [
                'rules' => [
                    'pil1'     => 'required|in:TKR,TPM,TAV,TBSM,RPL',
                    'pil2'     => 'required|in:TKR,TPM,TAV,TBSM,RPL|different:pil1',
                    'pil3'     => 'required|in:TKR,TPM,TAV,TBSM,RPL|different:pil1|different:pil2',
                    'gelombang_id' => 'required|exists:spmb_gelombangs,id',
                    'foto_akta'=> 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                    'foto_kk'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                ],
                'messages' => [
                    'pil2.different' => 'Pilihan jurusan II tidak boleh sama dengan Pilihan I.',
                    'pil3.different' => 'Pilihan jurusan III tidak boleh sama dengan Pilihan I atau II.',
                ],
            ],
            5 => [
                'rules' => [
                    'setuju' => 'required|accepted',
                ],
                'messages' => [
                    'setuju.required' => 'Anda harus menyetujui pernyataan untuk melanjutkan.',
                    'setuju.accepted' => 'Anda harus menyetujui pernyataan untuk melanjutkan.',
                ],
            ],
            default => ['rules' => []],
        };
    }

    // ──────────────────────────────────────────────
    // SUKSES & CETAK
    // ──────────────────────────────────────────────

    public function sukses($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('pages.informasi.sukses', compact('pendaftaran'));
    }

    public function cetak(Pendaftaran $pendaftaran)
    {
        return view('admin.pendaftaran.cetak', compact('pendaftaran'));
    }

    // ──────────────────────────────────────────────
    // TES GAYA BELAJAR — Login via No. Daftar + Tgl Lahir
    // ──────────────────────────────────────────────

    public function showLoginTes()
    {
        // Jika sudah punya sesi tes aktif, langsung ke halaman tes
        if (session('gaya_belajar_pendaftaran_id') || session('siswa_akun_id')) {
            return redirect()->route('spmb.tes-gaya-belajar');
        }
        return view('pages.spmb.login_tes');
    }

    public function loginTes(\Illuminate\Http\Request $request)
    {
        $usingDropdown = $request->filled('tgl') || $request->filled('bulan') || $request->filled('tahun') || !$request->has('tanggal_lahir');

        if ($usingDropdown) {
            $request->validate([
                'no_daftar' => 'required|string|max:30',
                'tgl'       => ['required', 'regex:/^(0?[1-9]|[12][0-9]|3[01])$/'],
                'bulan'     => ['required', 'regex:/^(0?[1-9]|1[0-2])$/'],
                'tahun'     => ['required', 'integer', 'between:1990,' . date('Y')],
            ], [
                'no_daftar.required' => 'Nomor pendaftaran wajib diisi.',
                'tgl.required'       => 'Tanggal lahir wajib dipilih.',
                'bulan.required'     => 'Bulan lahir wajib dipilih.',
                'tahun.required'     => 'Tahun lahir wajib dipilih.',
            ]);

            if (!checkdate((int) $request->bulan, (int) $request->tgl, (int) $request->tahun)) {
                return back()->withInput()->withErrors([
                    'tanggal_lahir' => 'Format tanggal lahir tidak valid.',
                ]);
            }

            $tglInput = sprintf('%04d-%02d-%02d', (int) $request->tahun, (int) $request->bulan, (int) $request->tgl);
        } else {
            $request->validate([
                'no_daftar'     => 'required|string|max:30',
                'tanggal_lahir' => 'required|date',
            ], [
                'no_daftar.required'     => 'Nomor pendaftaran wajib diisi.',
                'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
                'tanggal_lahir.date'     => 'Format tanggal lahir tidak valid.',
            ]);

            $tglInput = \Carbon\Carbon::parse($request->tanggal_lahir)->format('Y-m-d');
        }

        $pendaftaran = Pendaftaran::whereRaw('UPPER(no_daftar) = ?', [strtoupper(trim($request->no_daftar))])->first();

        if (!$pendaftaran) {
            return back()->withInput()->withErrors([
                'no_daftar' => 'Nomor pendaftaran tidak ditemukan. Periksa kembali nomor Anda.',
            ]);
        }

        if (!$pendaftaran->tanggal_lahir) {
            return back()->withInput()->withErrors([
                'tanggal_lahir' => 'Data tanggal lahir pada pendaftaran belum tersedia. Hubungi panitia.',
            ]);
        }

        // Cocokkan tanggal lahir
        $tglDb = $pendaftaran->tanggal_lahir->format('Y-m-d');

        if ($tglInput !== $tglDb) {
            return back()->withInput()->withErrors([
                'tanggal_lahir' => 'Tanggal lahir tidak sesuai dengan data pendaftaran.',
            ]);
        }

        if (!$pendaftaran->verified_at) {
            return back()->withInput()->withErrors([
                'no_daftar' => 'Berkas pendaftaran Anda belum diverifikasi oleh petugas. Silakan datang ke sekolah terlebih dahulu.',
            ]);
        }

        // Simpan ke session
        session(['gaya_belajar_pendaftaran_id' => $pendaftaran->id]);

        if ($pendaftaran->gaya_belajar_verified_at && !$pendaftaran->matematika_verified_at) {
            return redirect()->route('spmb.tes-matematika');
        }

        return redirect()->route('spmb.tes-gaya-belajar');
    }

    public function logoutTes()
    {
        session()->forget('gaya_belajar_pendaftaran_id');
        return redirect()->route('spmb.tes-gaya-belajar.login')
            ->with('success', 'Anda telah keluar dari sesi Tes Gaya Belajar.');
    }

    // ──────────────────────────────────────────────
    // TES GAYA BELAJAR — Show & Simpan
    // ──────────────────────────────────────────────

    /**
     * Ambil pendaftaran dari sesi aktif (siswa login atau tes login).
     */
    private function getTesPendaftaran(): ?Pendaftaran
    {
        // Cara 1: login via no_daftar + tgl_lahir
        if ($id = session('gaya_belajar_pendaftaran_id')) {
            return Pendaftaran::find($id);
        }
        // Cara 2: login via akun siswa
        if ($siswaId = session('siswa_akun_id')) {
            $siswa = SiswaAkun::find($siswaId);
            return $siswa ? $siswa->pendaftaran : null;
        }
        return null;
    }

    public function showTesGayaBelajar()
    {
        $pendaftaran = $this->getTesPendaftaran();

        if (!$pendaftaran) {
            return redirect()->route('spmb.tes-gaya-belajar.login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses Tes Gaya Belajar.');
        }

        if (!$pendaftaran->verified_at) {
            return redirect()->route('spmb.tes-gaya-belajar.login')
                ->with('warning', 'Tes Gaya Belajar hanya dapat diakses setelah berkas pendaftaran Anda diverifikasi oleh petugas.');
        }

        if ($pendaftaran->gaya_belajar_verified_at && !$pendaftaran->matematika_verified_at) {
            return redirect()->route('spmb.tes-matematika');
        }

        return view('pages.spmb.tes_gaya_belajar', compact('pendaftaran'));
    }

    public function simpanTesGayaBelajar(\Illuminate\Http\Request $request)
    {
        $pendaftaran = $this->getTesPendaftaran();

        if (!$pendaftaran || !$pendaftaran->verified_at) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sesi telah berakhir atau pendaftaran belum terverifikasi. Silakan login kembali.'
            ], 403);
        }

        // Validate the 24 questions, cita_cita, alasan_jurusan, and pemantapan_minat
        $rules = [
            'cita_cita'              => 'required|string|max:255',
            'alasan_jurusan'         => 'required|array|min:1',
            'alasan_jurusan.*'       => 'string|max:255',
            'alasan_jurusan_lainnya' => 'nullable|string|max:255',
            'pemantapan_minat'       => 'required|array|size:5',
        ];
        for ($i = 1; $i <= 24; $i++) {
            $rules["q$i"] = 'required|integer|between:1,3';
        }
        for ($i = 1; $i <= 5; $i++) {
            $rules["pemantapan_minat.$i"] = 'required|integer|between:1,5';
        }

        $request->validate($rules);

        $alasanJurusan = array_values($request->input('alasan_jurusan', []));
        $alasanLainnya = in_array('Lainnya', $alasanJurusan, true)
            ? trim((string) $request->input('alasan_jurusan_lainnya', ''))
            : null;

        if (in_array('Lainnya', $alasanJurusan, true) && $alasanLainnya === '') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Mohon tuliskan alasan memilih jurusan pada kolom Lainnya.',
            ], 422);
        }

        $pemantapanMinat = [];
        for ($i = 1; $i <= 5; $i++) {
            $pemantapanMinat[$i] = (int) $request->input("pemantapan_minat.$i");
        }

        // Calculate VARK scores
        $visual = 0;
        $auditori = 0;
        $kinestetik = 0;

        for ($i = 1; $i <= 8; $i++) {
            $visual += (int) $request->input("q$i");
        }
        for ($i = 9; $i <= 16; $i++) {
            $auditori += (int) $request->input("q$i");
        }
        for ($i = 17; $i <= 24; $i++) {
            $kinestetik += (int) $request->input("q$i");
        }

        // Determine dominant style
        $max = max($visual, $auditori, $kinestetik);
        if ($max === $visual) {
            $dominan = 'Visual';
            $deskripsi = "Anda sangat kuat dalam memahami informasi secara visual. Gambar, diagram, peta konsep, warna-warni, serta video peragaan akan sangat membantu Anda dalam belajar dan mengingat sesuatu.";
            $potensi = "Rekomendasi Karir/Studi: Desainer Grafis, Arsitek, Videografer, Programmer UI/UX, Editor Video, Ahli Pemetaan.";
        } elseif ($max === $auditori) {
            $dominan = 'Auditori';
            $deskripsi = "Anda belajar paling efektif melalui pendengaran. Penjelasan lisan, diskusi kelompok, membaca dengan bersuara, podcast, atau mendengarkan rekaman penjelasan materi adalah metode belajar terbaik Anda.";
            $potensi = "Rekomendasi Karir/Studi: Penyiar Radio/Podcast, Konselor, Guru/Dosen, Humas/PR, Penerjemah, Musisi.";
        } else {
            $dominan = 'Kinestetik';
            $deskripsi = "Anda sangat menyukai pembelajaran praktis dan bergerak. Praktikum langsung, eksperimen di laboratorium, simulasi, merakit alat, dan aktivitas fisik membuat Anda belajar secara mendalam.";
            $potensi = "Rekomendasi Karir/Studi: Operator Mesin, Montir/Mekanik Otomotif, Atlet, Praktisi Olahraga, Pekerja Lapangan, Wirausaha Manufaktur.";
        }

        // Update database
        $pendaftaran->update([
            'gaya_belajar_tipe'              => strtolower($dominan),
            'gaya_belajar_minat_bakat'       => 'Cita-cita: ' . $request->cita_cita,
            'gaya_belajar_catatan'           => "Skor - Visual: $visual, Auditori: $auditori, Kinestetik: $kinestetik",
            'gaya_belajar_petugas'           => 'Siswa (Mandiri)',
            'gaya_belajar_verified_at'       => now(),
            'alasan_memilih_jurusan'         => $alasanJurusan,
            'alasan_memilih_jurusan_lainnya' => $alasanLainnya,
            'pemantapan_minat'               => $pemantapanMinat,
        ]);

        // Pertahankan session gaya_belajar_pendaftaran_id agar siswa langsung lanjut ke Tes Matematika Dasar
        return response()->json([
            'status'     => 'success',
            'nama'       => $pendaftaran->nama_lengkap,
            'visual'     => $visual,
            'auditori'   => $auditori,
            'kinestetik' => $kinestetik,
            'dominan'    => $dominan,
            'deskripsi'  => $deskripsi,
            'potensi'    => $potensi,
            'next_url'   => route('spmb.tes-matematika'),
        ]);
    }

    public function hasilTesGayaBelajar(Pendaftaran $pendaftaran)
    {
        return view('pages.spmb.hasil_tes', compact('pendaftaran'));
    }

    // ──────────────────────────────────────────────
    // TES MATEMATIKA DASAR — Show, Simpan & Hasil
    // ──────────────────────────────────────────────

    public function showTesMatematika()
    {
        $pendaftaran = $this->getTesPendaftaran();

        if (!$pendaftaran) {
            return redirect()->route('spmb.tes-gaya-belajar.login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses Tes Matematika Dasar.');
        }

        if (!$pendaftaran->verified_at) {
            return redirect()->route('spmb.tes-gaya-belajar.login')
                ->with('warning', 'Tes hanya dapat diakses setelah berkas pendaftaran Anda diverifikasi oleh petugas.');
        }

        if (!$pendaftaran->gaya_belajar_verified_at) {
            return redirect()->route('spmb.tes-gaya-belajar')
                ->with('warning', 'Silakan selesaikan Tes Gaya Belajar terlebih dahulu sebelum mengerjakan Tes Matematika Dasar.');
        }

        if (SoalMatematika::count() > 0) {
            $soalList = SoalMatematika::aktif()->get()->map(function ($item, $index) {
                return [
                    'id'         => $item->id,
                    'nomor'      => $index + 1,
                    'pertanyaan' => $item->pertanyaan,
                    'opsi'       => [
                        'A' => $item->opsi_a,
                        'B' => $item->opsi_b,
                        'C' => $item->opsi_c,
                        'D' => $item->opsi_d,
                    ],
                ];
            })->values()->all();
        } else {
            $soalList = collect(config('tes_matematika.soal'))->map(function ($item, $index) {
                return [
                    'id'         => $item['id'],
                    'nomor'      => $index + 1,
                    'pertanyaan' => $item['pertanyaan'],
                    'opsi'       => $item['opsi'],
                ];
            })->values()->all();
        }

        return view('pages.spmb.tes_matematika', compact('pendaftaran', 'soalList'));
    }

    public function simpanTesMatematika(\Illuminate\Http\Request $request)
    {
        $pendaftaran = $this->getTesPendaftaran();

        if (!$pendaftaran || !$pendaftaran->verified_at) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Sesi telah berakhir atau pendaftaran belum terverifikasi. Silakan login kembali.',
            ], 403);
        }

        if (!$pendaftaran->gaya_belajar_verified_at) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Silakan selesaikan Tes Gaya Belajar terlebih dahulu.',
            ], 422);
        }

        if (SoalMatematika::count() > 0) {
            $soalList = SoalMatematika::aktif()->get()->map(function ($item) {
                return [
                    'id'    => $item->id,
                    'kunci' => strtoupper($item->kunci),
                ];
            })->values()->all();
        } else {
            $soalList = config('tes_matematika.soal');
        }
        $rules = [];
        foreach ($soalList as $soal) {
            $rules['q' . $soal['id']] = 'required|in:A,B,C,D';
        }

        $request->validate($rules);

        $benar = 0;
        $total = count($soalList);
        $jawabanSiswa = [];

        foreach ($soalList as $soal) {
            $key = 'q' . $soal['id'];
            $jawaban = strtoupper((string) $request->input($key));
            $jawabanSiswa[$soal['id']] = $jawaban;

            if ($jawaban === $soal['kunci']) {
                $benar++;
            }
        }

        $salah = $total - $benar;
        $skor  = $total > 0 ? (int) round(($benar / $total) * 100) : 0;

        if ($skor >= 85) {
            $kategori = 'Sangat Baik';
        } elseif ($skor >= 70) {
            $kategori = 'Baik';
        } elseif ($skor >= 55) {
            $kategori = 'Cukup';
        } else {
            $kategori = 'Perlu Bimbingan';
        }

        $pendaftaran->update([
            'matematika_skor'        => $skor,
            'matematika_benar'       => $benar,
            'matematika_total'       => $total,
            'matematika_jawaban'     => $jawabanSiswa,
            'matematika_verified_at' => now(),
        ]);

        // Akhiri sesi tes publik setelah kedua tes selesai
        session()->forget('gaya_belajar_pendaftaran_id');

        return response()->json([
            'status'   => 'success',
            'nama'     => $pendaftaran->nama_lengkap,
            'benar'    => $benar,
            'salah'    => $salah,
            'total'    => $total,
            'skor'     => $skor,
            'kategori' => $kategori,
        ]);
    }

    public function hasilTesMatematika(Pendaftaran $pendaftaran)
    {
        return view('pages.spmb.hasil_tes', compact('pendaftaran'));
    }
}

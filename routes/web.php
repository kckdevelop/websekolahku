<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\AdminPrestasiController;
use App\Http\Controllers\AdminGaleriFotoController;
use App\Http\Controllers\AdminGaleriVideoController;
use App\Http\Controllers\AdminTestimoniController;
use App\Http\Controllers\AdminPendaftaranController;
use App\Http\Controllers\AdminSiswaAkunController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\SiswaAuthController;
use App\Http\Controllers\AdminHeroController;
use App\Http\Controllers\AdminJurusanController;
use App\Http\Controllers\AdminSambutanController;
use App\Http\Controllers\AdminMitraController;
use App\Http\Controllers\AdminNoboxController;
use App\Http\Controllers\AdminWaGrupController;
use App\Http\Controllers\AdminSpmbGelombangController;
use App\Http\Controllers\AdminSpmbHalamanController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminPesanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PetugasKesehatanController;
use App\Http\Controllers\PetugasWawancaraController;
use App\Http\Controllers\PetugasPembayaranController;
use App\Http\Controllers\PetugasSeragamController;
use App\Http\Controllers\PetugasTesController;
use App\Http\Controllers\AdminPetugasWawancaraController;
use App\Http\Controllers\AdminSoalMatematikaController;
use App\Http\Controllers\AdminResetController;
use App\Http\Controllers\AdminDownloadPendaftaranController;
use App\Http\Controllers\AdminDownloadFileController;
use App\Http\Controllers\AdminBkkController;
use App\Http\Controllers\TefaController;
use App\Http\Controllers\AdminTefaController;
use App\Http\Controllers\DojoController;
use App\Http\Controllers\AdminDojoController;
use App\Http\Controllers\AdminSchoolSettingController;
use App\Http\Controllers\AdminDatabaseController;
use App\Http\Controllers\AdminAntrianController;
use App\Http\Controllers\PetugasAntrianController;
use App\Http\Controllers\AntrianDisplayController;
use App\Models\RiwayatPembayaran;

/*
|--------------------------------------------------------------------------
| Website Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $heroes = \App\Models\Hero::where('aktif', true)->orderBy('urutan', 'asc')->get();
    $sambutan = \App\Models\Sambutan::getSingle();
    $beritas = \App\Models\Berita::where('draft', false)->orderBy('tanggal', 'desc')->take(5)->get();
    $prestasis = \App\Models\Prestasi::orderBy('tanggal', 'desc')->take(6)->get();
    $testimonis = \App\Models\Testimoni::orderBy('created_at', 'desc')->take(6)->get();
    $mitras = \App\Models\Mitra::where('aktif', true)->orderBy('urutan', 'asc')->get();
    return view('pages.dashboard', compact('heroes', 'sambutan', 'beritas', 'prestasis', 'testimonis', 'mitras'));
});
Route::get('/galeri/galerifoto', function () {
    $galeriFoto = \App\Models\GaleriFoto::firstOrCreate(
        [],
        [
            'folder_id' => '0B6IFRRkB6oTeSUVBc1E2U3JxQVk',
            'judul' => 'Album Foto Kegiatan',
            'deskripsi' => 'Dokumentasi foto kegiatan dan prestasi SMK Muhammadiyah 1 Bantul',
        ]
    );
    return view('pages.galeri.galerifoto', compact('galeriFoto'));
});
Route::get('/profil/identitas', function () {
    return view('pages.profil.identitas');
});
Route::get('/profil/visi-misi', function () {
    return view('pages.profil.visi-misi');
});
Route::get('/profil/sejarah', function () {
    return view('pages.profil.sejarah');
});
Route::get('/profil/fasilitas', function () {
    return view('pages.profil.fasilitas');
});
Route::get('/profil/mitra', function () {
    $mitras = \App\Models\Mitra::where('aktif', true)->orderBy('urutan', 'asc')->get();
    return view('pages.profil.mitra', compact('mitras'));
});
Route::get('/galeri/galerivideo', function () {
    $galeriVideos = \App\Models\GaleriVideo::orderBy('tanggal', 'desc')->get();
    $kategoriList = \App\Models\GaleriVideo::distinct()->orderBy('kategori')->pluck('kategori');
    return view('pages.galeri.galerivideo', compact('galeriVideos', 'kategoriList'));
});
Route::get('/bkk', function () {
    $bkk = \App\Models\BkkSetting::getSingle();
    $lowongans = \App\Models\LowonganKerja::aktifTerbuka()->orderBy('urutan')->orderByDesc('created_at')->get();
    return view('pages.bkk.index', compact('bkk', 'lowongans'));
})->name('bkk');
Route::get('/tefa', [TefaController::class, 'index'])->name('tefa.index');
Route::get('/tefa/{product}', [TefaController::class, 'show'])->name('tefa.show');
Route::get('/dojo', [DojoController::class, 'index'])->name('dojo.index');
Route::get('/jurusan/{slug}', function ($slug) {
    $content = \App\Models\JurusanContent::where('slug', $slug)->where('aktif', true)->first();

    if (!$content) {
        abort(404);
    }

    // Load all active jurusan for the tab bar
    $allJurusan = \App\Models\JurusanContent::aktif()->get();

    // Try a slug-specific view first, fall back to generic show
    $specificView = 'pages.jurusan.' . $slug;
    $view = view()->exists($specificView) ? $specificView : 'pages.jurusan.show';

    return view($view, compact('content', 'allJurusan'));
})->name('jurusan.show');

Route::get('/informasi/spmb', function () {
    return redirect('/spmb', 301);
});
Route::get('/informasi/berita', function (\Illuminate\Http\Request $request) {
    $search = $request->query('search');
    $query = \App\Models\Berita::where('draft', false)->orderBy('tanggal', 'desc');
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('judul', 'like', "%{$search}%")
              ->orWhere('konten', 'like', "%{$search}%");
        });
    }
    $beritas = $query->paginate(9)->withQueryString();
    return view('pages.informasi.berita.index', compact('beritas', 'search'));
});
Route::get('/informasi/berita/{slug}', function ($slug) {
    $berita = \App\Models\Berita::where('slug', $slug)->where('draft', false)->firstOrFail();
    $lainnya = \App\Models\Berita::where('id', '!=', $berita->id)->where('draft', false)->orderBy('tanggal', 'desc')->take(5)->get();
    return view('pages.informasi.berita.show', compact('berita', 'lainnya'));
});
Route::get('/informasi/prestasi', function (\Illuminate\Http\Request $request) {
    $kategori = $request->query('kategori');
    $query = \App\Models\Prestasi::orderBy('tanggal', 'desc');
    if ($kategori) {
        $query->where('kategori', $kategori);
    }
    $prestasis = $query->paginate(12)->withQueryString();
    $kategoriList = \App\Models\Prestasi::distinct()->orderBy('kategori')->pluck('kategori');
    return view('pages.informasi.prestasi.index', compact('prestasis', 'kategoriList', 'kategori'));
});
Route::get('/informasi/prestasi/{id}', function ($id) {
    $prestasi = \App\Models\Prestasi::findOrFail($id);
    $lainnya = \App\Models\Prestasi::where('id', '!=', $prestasi->id)->orderBy('tanggal', 'desc')->take(5)->get();
    return view('pages.informasi.prestasi.show', compact('prestasi', 'lainnya'));
});
Route::get('/informasi/download', function (\Illuminate\Http\Request $request) {
    $search = $request->query('search');
    $kategori = $request->query('kategori');

    $query = \App\Models\DownloadFile::where('aktif', true)->orderByDesc('created_at');

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('judul', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%")
              ->orWhere('file_name', 'like', "%{$search}%");
        });
    }

    if ($kategori) {
        $query->where('kategori', $kategori);
    }

    $files = $query->paginate(12)->withQueryString();
    $kategoriList = \App\Models\DownloadFile::where('aktif', true)
        ->whereNotNull('kategori')
        ->where('kategori', '!=', '')
        ->distinct()
        ->orderBy('kategori')
        ->pluck('kategori');

    return view('pages.informasi.download', compact('files', 'kategoriList', 'search', 'kategori'));
})->name('informasi.download.index');

Route::get('/informasi/download/{downloadFile}', function (\App\Models\DownloadFile $downloadFile) {
    if (!$downloadFile->aktif || !\Illuminate\Support\Facades\Storage::disk('public')->exists($downloadFile->file_path)) {
        abort(404);
    }
    $downloadFile->increment('jumlah_download');
    return \Illuminate\Support\Facades\Storage::disk('public')->download($downloadFile->file_path, $downloadFile->file_name);
})->name('informasi.download.file');

Route::get('/informasi/kontak', function () {
    $latestIds = \App\Models\Pesan::orderBy('created_at', 'desc')
        ->limit(40)
        ->pluck('id');

    $pesans = \App\Models\Pesan::with(['balasans.user'])
        ->whereIn('id', $latestIds)
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->withQueryString()
        ->fragment('daftar-pesan');

    return view('pages.informasi.kontak', compact('pesans'));
});
Route::post('/informasi/kontak', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subjek' => 'required|string|max:255',
        'pesan' => 'required|string',
    ]);

    \App\Models\Pesan::create($validated);

    return response()->json(['success' => true, 'message' => 'Pesan Anda berhasil dikirim!']);
})->name('kontak.store');

Route::get('/docs/api-pdf', function () {
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.api_documentation');
    return $pdf->setPaper('a4', 'portrait')->stream('api-documentation.pdf');
})->name('docs.api-pdf');

Route::get('/docs/proposal-pdf', function () {
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.proposal');
    return $pdf->setPaper('a4', 'portrait')->stream('proposal-penawaran-websekolah.pdf');
})->name('docs.proposal-pdf');

Route::get('/docs/panduan-pdf', function () {
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.panduan');
    return $pdf->setPaper('a4', 'portrait')->stream('buku-panduan-aplikasi-websekolah.pdf');
})->name('docs.panduan-pdf');

/*
|--------------------------------------------------------------------------
| SPMB (Seleksi Penerimaan Murid Baru) Routes
|--------------------------------------------------------------------------
*/
Route::prefix('spmb')->name('spmb.')->group(function () {

    // Combined Landing Page
    Route::get('/', [PendaftaranController::class, 'showSpmb'])->name('daftar');

    Route::get('/daftar', function () {
        return redirect()->route('spmb.daftar', [], 301);
    });

    // Auth Siswa (Register, Verifikasi, Login)
    Route::get('/register', [SiswaAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [SiswaAuthController::class, 'register'])->name('register.post');
    Route::get('/verifikasi', [SiswaAuthController::class, 'showVerifikasi'])->name('verifikasi');
    Route::post('/verifikasi', [SiswaAuthController::class, 'verifikasi'])->name('verifikasi.post');
    Route::post('/resend-otp', [SiswaAuthController::class, 'resendOTP'])->name('resend.otp');
    Route::get('/login', [SiswaAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [SiswaAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [SiswaAuthController::class, 'logout'])->name('logout');

    // Formulir (Protected - butuh login siswa)
    Route::middleware('siswa.auth')->group(function () {
        Route::get('/formulir/{step?}', [PendaftaranController::class, 'showFormulir'])
            ->where('step', '[1-5]')
            ->name('formulir');
        Route::post('/formulir/{step}', [PendaftaranController::class, 'simpanStep'])
            ->where('step', '[1-5]')
            ->name('formulir.simpan');
    });

    // Tes Gaya Belajar — login publik via No. Daftar + Tgl Lahir
    Route::get('/tes-gaya-belajar/login',  [PendaftaranController::class, 'showLoginTes'])->name('tes-gaya-belajar.login');
    Route::post('/tes-gaya-belajar/login', [PendaftaranController::class, 'loginTes'])->name('tes-gaya-belajar.login.post');
    Route::post('/tes-gaya-belajar/logout',[PendaftaranController::class, 'logoutTes'])->name('tes-gaya-belajar.logout');

    // Tes Gaya Belajar — halaman tes (diakses via sesi siswa ATAU sesi tes)
    Route::get('/tes-gaya-belajar',  [PendaftaranController::class, 'showTesGayaBelajar'])->name('tes-gaya-belajar');
    Route::post('/tes-gaya-belajar', [PendaftaranController::class, 'simpanTesGayaBelajar'])->name('tes-gaya-belajar.simpan');

    // Halaman Hasil Tes (setelah submit tanpa siswa session)
    Route::get('/tes-gaya-belajar/hasil/{pendaftaran}', [PendaftaranController::class, 'hasilTesGayaBelajar'])->name('tes-gaya-belajar.hasil');

    // Tes Matematika Dasar — halaman tes (setelah menyelesaikan tes gaya belajar)
    Route::get('/tes-matematika',  [PendaftaranController::class, 'showTesMatematika'])->name('tes-matematika');
    Route::post('/tes-matematika', [PendaftaranController::class, 'simpanTesMatematika'])->name('tes-matematika.simpan');
    Route::get('/tes-matematika/hasil/{pendaftaran}', [PendaftaranController::class, 'hasilTesMatematika'])->name('tes-matematika.hasil');

    // Public (Sukses & Cetak — tanpa login)
    Route::get('/sukses/{id}', [PendaftaranController::class, 'sukses'])->name('sukses');
    Route::get('/cetak/{pendaftaran}', [PendaftaranController::class, 'cetak'])->name('cetak');
});

/*
|--------------------------------------------------------------------------
| Admin Auth Routes (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
});

Route::redirect('/admin', '/admin/dashboard');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Logout bisa diakses semua role yang sudah login (tanpa cek role)
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('logout.get');

    // Common routes (accessible by both admin & admin_pendaftaran)
    Route::middleware('admin.role:admin,admin_pendaftaran')->group(function() {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    });

    // SPMB / PPDB routes (accessible by admin & admin_pendaftaran)
    Route::middleware('admin.role:admin,admin_pendaftaran')->group(function() {
        // Pengaturan Gelombang SPMB
        Route::post('/gelombang/{gelombang}/toggle-active', [AdminSpmbGelombangController::class, 'toggleActive'])->name('gelombang.toggleActive');
        Route::resource('gelombang', AdminSpmbGelombangController::class);

        // Pengaturan Halaman SPMB
        Route::get('/spmb-halaman', [AdminSpmbHalamanController::class, 'edit'])->name('spmb-halaman.edit');
        Route::put('/spmb-halaman', [AdminSpmbHalamanController::class, 'update'])->name('spmb-halaman.update');
        Route::get('/spmb-status', [AdminSpmbHalamanController::class, 'editStatus'])->name('spmb-status.edit');
        Route::put('/spmb-status', [AdminSpmbHalamanController::class, 'updateStatus'])->name('spmb-status.update');

        // Pendaftaran (Full CRUD + print)
        Route::get('/akun-pendaftar', [AdminSiswaAkunController::class, 'index'])->name('akun-pendaftar.index');
        Route::get('/akun-pendaftar/{siswaAkun}', [AdminSiswaAkunController::class, 'show'])->name('akun-pendaftar.show');
        Route::delete('/akun-pendaftar/{siswaAkun}', [AdminSiswaAkunController::class, 'destroy'])->name('akun-pendaftar.destroy');
        Route::get('/pendaftaran/laporan', [AdminPendaftaranController::class, 'laporan'])->name('pendaftaran.laporan');
        Route::get('/pendaftaran/statistik', [AdminPendaftaranController::class, 'statistik'])->name('pendaftaran.statistik');
        Route::get('/pendaftaran/{pendaftaran}/cetak', [AdminPendaftaranController::class, 'cetak'])->name('pendaftaran.cetak');
        Route::patch('/pendaftaran/{pendaftaran}/status', [AdminPendaftaranController::class, 'updateStatus'])->name('pendaftaran.updateStatus');
        Route::resource('pendaftaran', AdminPendaftaranController::class);

        // Petugas Pewawancara
        Route::get('/petugas-wawancara', [AdminPetugasWawancaraController::class, 'index'])->name('petugas-wawancara.index');
        Route::post('/petugas-wawancara', [AdminPetugasWawancaraController::class, 'store'])->name('petugas-wawancara.store');
        Route::put('/petugas-wawancara/{petugasWawancara}', [AdminPetugasWawancaraController::class, 'update'])->name('petugas-wawancara.update');
        Route::delete('/petugas-wawancara/{petugasWawancara}', [AdminPetugasWawancaraController::class, 'destroy'])->name('petugas-wawancara.destroy');

        // Soal Tes Matematika Dasar
        Route::get('/soal-matematika', [AdminSoalMatematikaController::class, 'index'])->name('soal-matematika.index');
        Route::post('/soal-matematika', [AdminSoalMatematikaController::class, 'store'])->name('soal-matematika.store');
        Route::put('/soal-matematika/{soalMatematika}', [AdminSoalMatematikaController::class, 'update'])->name('soal-matematika.update');
        Route::post('/soal-matematika/{soalMatematika}/toggle-aktif', [AdminSoalMatematikaController::class, 'toggleAktif'])->name('soal-matematika.toggle-aktif');
        Route::delete('/soal-matematika/{soalMatematika}', [AdminSoalMatematikaController::class, 'destroy'])->name('soal-matematika.destroy');

        // Reset Pendaftaran
        Route::get('/reset-pendaftaran', [AdminResetController::class, 'index'])->name('reset.index');
        Route::post('/reset-pendaftaran', [AdminResetController::class, 'reset'])->name('reset.post');

        // Download Pendaftaran (Excel)
        Route::get('/download-pendaftaran', [AdminDownloadPendaftaranController::class, 'index'])->name('download.pendaftaran');
        Route::get('/download-pendaftaran/excel', [AdminDownloadPendaftaranController::class, 'download'])->name('download.pendaftaran.excel');

        // Pengelolaan Antrian PPDB (Terpadu di Admin Utama)
        Route::get('/antrian', [AdminAntrianController::class, 'index'])->name('antrian.index');
        Route::post('/antrian/unit', [AdminAntrianController::class, 'storeUnit'])->name('antrian.unit.store');
        Route::put('/antrian/unit/{id}', [AdminAntrianController::class, 'updateUnit'])->name('antrian.unit.update');
        Route::delete('/antrian/unit/{id}', [AdminAntrianController::class, 'destroyUnit'])->name('antrian.unit.destroy');
        Route::post('/antrian/loket', [AdminAntrianController::class, 'storeLoket'])->name('antrian.loket.store');
        Route::put('/antrian/loket/{id}', [AdminAntrianController::class, 'updateLoket'])->name('antrian.loket.update');
        Route::delete('/antrian/loket/{id}', [AdminAntrianController::class, 'destroyLoket'])->name('antrian.loket.destroy');
        Route::post('/antrian/ketugasan', [AdminAntrianController::class, 'updateKetugasanLoket'])->name('antrian.ketugasan.update');
        Route::post('/antrian/reset/{unitId}', [AdminAntrianController::class, 'resetUnit'])->name('antrian.reset');
        Route::post('/antrian/running-text', [AdminAntrianController::class, 'updateRunningText'])->name('antrian.running-text.update');
        Route::post('/antrian/video', [AdminAntrianController::class, 'storeVideo'])->name('antrian.video.store');
        Route::patch('/antrian/video/{id}/toggle', [AdminAntrianController::class, 'toggleVideo'])->name('antrian.video.toggle');
        Route::delete('/antrian/video/{id}', [AdminAntrianController::class, 'destroyVideo'])->name('antrian.video.destroy');
        Route::get('/antrian/laporan', [AdminAntrianController::class, 'laporan'])->name('antrian.laporan');
        Route::get('/antrian/laporan/export', [AdminAntrianController::class, 'exportLaporan'])->name('antrian.laporan.export');
    });

    // Content / System routes (accessible ONLY by admin)
    Route::middleware('admin.role:admin')->group(function() {
        Route::resource('berita', AdminBeritaController::class)->parameters(['berita' => 'berita']);
        Route::resource('prestasi', AdminPrestasiController::class);
        Route::get('/download-file', [AdminDownloadFileController::class, 'index'])->name('download-file.index');
        Route::post('/download-file', [AdminDownloadFileController::class, 'store'])->name('download-file.store');
        Route::put('/download-file/{downloadFile}', [AdminDownloadFileController::class, 'update'])->name('download-file.update');
        Route::post('/download-file/{downloadFile}/toggle-aktif', [AdminDownloadFileController::class, 'toggleAktif'])->name('download-file.toggle-aktif');
        Route::delete('/download-file/{downloadFile}', [AdminDownloadFileController::class, 'destroy'])->name('download-file.destroy');
        Route::resource('galeri_foto', AdminGaleriFotoController::class);
        Route::resource('galeri_video', AdminGaleriVideoController::class);
        Route::resource('testimoni', AdminTestimoniController::class);
        Route::resource('hero', AdminHeroController::class);
        Route::resource('jurusan', AdminJurusanController::class);
        Route::resource('mitra', AdminMitraController::class);

        Route::get('/sambutan', [AdminSambutanController::class, 'edit'])->name('sambutan.edit');
        Route::put('/sambutan', [AdminSambutanController::class, 'update'])->name('sambutan.update');

        Route::get('/nobox', [AdminNoboxController::class, 'edit'])->name('nobox.edit');
        Route::put('/nobox', [AdminNoboxController::class, 'update'])->name('nobox.update');
        Route::post('/nobox/test', [AdminNoboxController::class, 'testSend'])->name('nobox.test');

        Route::get('/kirim-link-grup-wa', [AdminWaGrupController::class, 'index'])->name('wa-grup.index');
        Route::put('/kirim-link-grup-wa/template', [AdminWaGrupController::class, 'updateTemplate'])->name('wa-grup.template.update');
        Route::post('/kirim-link-grup-wa/{pendaftaran}/kirim', [AdminWaGrupController::class, 'kirim'])->name('wa-grup.kirim');

        Route::get('/school-setting', [AdminSchoolSettingController::class, 'edit'])->name('school-setting.edit');
        Route::put('/school-setting', [AdminSchoolSettingController::class, 'update'])->name('school-setting.update');

        // Backup & Restore Database
        Route::get('/database', [AdminDatabaseController::class, 'index'])->name('database.index');
        Route::post('/database/backup', [AdminDatabaseController::class, 'backup'])->name('database.backup');
        Route::get('/database/download/{filename}', [AdminDatabaseController::class, 'download'])->name('database.download');
        Route::post('/database/restore', [AdminDatabaseController::class, 'restore'])->name('database.restore');
        Route::post('/database/restore-file/{filename}', [AdminDatabaseController::class, 'restoreFromFile'])->name('database.restore-file');
        Route::delete('/database/file/{filename}', [AdminDatabaseController::class, 'destroy'])->name('database.destroy');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::resource('pesan', AdminPesanController::class)->only(['index', 'show', 'destroy']);
        Route::post('/pesan/{pesan}/reply', [AdminPesanController::class, 'reply'])->name('pesan.reply');

        // Bursa Kerja Khusus (BKK)
        Route::get('/bkk/setting', [AdminBkkController::class, 'editSetting'])->name('bkk.setting');
        Route::put('/bkk/setting', [AdminBkkController::class, 'updateSetting'])->name('bkk.setting.update');
        Route::get('/bkk/lowongan', [AdminBkkController::class, 'indexLowongan'])->name('bkk.lowongan.index');
        Route::get('/bkk/lowongan/create', [AdminBkkController::class, 'createLowongan'])->name('bkk.lowongan.create');
        Route::post('/bkk/lowongan', [AdminBkkController::class, 'storeLowongan'])->name('bkk.lowongan.store');
        Route::get('/bkk/lowongan/{lowongan}/edit', [AdminBkkController::class, 'editLowongan'])->name('bkk.lowongan.edit');
        Route::put('/bkk/lowongan/{lowongan}', [AdminBkkController::class, 'updateLowongan'])->name('bkk.lowongan.update');
        Route::delete('/bkk/lowongan/{lowongan}', [AdminBkkController::class, 'destroyLowongan'])->name('bkk.lowongan.destroy');
        Route::post('/bkk/lowongan/{lowongan}/toggle-aktif', [AdminBkkController::class, 'toggleAktifLowongan'])->name('bkk.lowongan.toggle-aktif');

        // Teaching Factory (Tefa)
        Route::get('/tefa/setting', [AdminTefaController::class, 'editSetting'])->name('tefa.setting');
        Route::put('/tefa/setting', [AdminTefaController::class, 'updateSetting'])->name('tefa.setting.update');
        Route::get('/tefa/products', [AdminTefaController::class, 'indexProducts'])->name('tefa.products.index');
        Route::get('/tefa/products/create', [AdminTefaController::class, 'createProduct'])->name('tefa.products.create');
        Route::post('/tefa/products', [AdminTefaController::class, 'storeProduct'])->name('tefa.products.store');
        Route::get('/tefa/products/{product}/edit', [AdminTefaController::class, 'editProduct'])->name('tefa.products.edit');
        Route::put('/tefa/products/{product}', [AdminTefaController::class, 'updateProduct'])->name('tefa.products.update');
        Route::delete('/tefa/products/{product}', [AdminTefaController::class, 'destroyProduct'])->name('tefa.products.destroy');

        // Dojo SMK
        Route::get('/dojo/setting', [AdminDojoController::class, 'editSetting'])->name('dojo.setting');
        Route::put('/dojo/setting', [AdminDojoController::class, 'updateSetting'])->name('dojo.setting.update');
        Route::get('/dojo/photos', [AdminDojoController::class, 'indexPhotos'])->name('dojo.photos.index');
        Route::get('/dojo/photos/create', [AdminDojoController::class, 'createPhoto'])->name('dojo.photos.create');
        Route::post('/dojo/photos', [AdminDojoController::class, 'storePhoto'])->name('dojo.photos.store');
        Route::get('/dojo/photos/{photo}/edit', [AdminDojoController::class, 'editPhoto'])->name('dojo.photos.edit');
        Route::put('/dojo/photos/{photo}', [AdminDojoController::class, 'updatePhoto'])->name('dojo.photos.update');
        Route::delete('/dojo/photos/{photo}', [AdminDojoController::class, 'destroyPhoto'])->name('dojo.photos.destroy');
        Route::post('/dojo/photos/{photo}/toggle-aktif', [AdminDojoController::class, 'toggleAktifPhoto'])->name('dojo.photos.toggle-aktif');
    });
});

/*
|--------------------------------------------------------------------------
| Petugas Pendaftaran Routes
|--------------------------------------------------------------------------
|
*/
Route::middleware('petugas.auth')->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [PetugasController::class, 'laporan'])->name('laporan');
    Route::get('/pendaftar', [PetugasController::class, 'pendaftar'])->name('pendaftar');
    Route::get('/pendaftaran/create', [PetugasController::class, 'create'])->name('create');
    Route::post('/pendaftaran', [PetugasController::class, 'store'])->name('store');
    Route::get('/pendaftaran/{pendaftaran}', [PetugasController::class, 'show'])->name('show');
    Route::put('/pendaftaran/{pendaftaran}', [PetugasController::class, 'update'])->name('update');
    Route::delete('/pendaftaran/{pendaftaran}', [PetugasController::class, 'destroy'])->name('destroy');
    Route::post('/pendaftaran/{pendaftaran}/foto', [PetugasController::class, 'uploadFoto'])->name('upload.foto');
    Route::post('/pendaftaran/{pendaftaran}/berkas', [PetugasController::class, 'updateBerkas'])->name('update.berkas');
    Route::get('/pendaftaran/{pendaftaran}/kartu', [PetugasController::class, 'kartu'])->name('kartu');

    // Nomor Antrian (Fokus Pemanggilan & Proses)
    Route::get('/antrian', [PetugasAntrianController::class, 'index'])->name('antrian.index');
    Route::get('/antrian/{loketId}/waiting-stats', [PetugasAntrianController::class, 'waitingStats'])->name('antrian.waiting-stats');
    Route::post('/antrian/{loketId}/panggil', [PetugasAntrianController::class, 'panggil'])->name('antrian.panggil');
    Route::post('/antrian/{loketId}/ulang', [PetugasAntrianController::class, 'ulang'])->name('antrian.ulang');
    Route::post('/antrian/{loketId}/proses', [PetugasAntrianController::class, 'proses'])->name('antrian.proses');
    Route::post('/antrian/{loketId}/lewati', [PetugasAntrianController::class, 'lewati'])->name('antrian.lewati');
    Route::post('/antrian/{loketId}/panggil-ulang', [PetugasAntrianController::class, 'panggilUlang'])->name('antrian.panggil-ulang');
});

// Public / Kiosk & Layar Display Antrian
Route::prefix('antrian')->name('antrian.')->group(function () {
    Route::get('/ambil', [AntrianDisplayController::class, 'ambilIndex'])->name('ambil');
    Route::post('/ambil', [AntrianDisplayController::class, 'ambilStore'])->name('ambil.store');
    Route::get('/selesai/{id}', [AntrianDisplayController::class, 'selesai'])->name('selesai');
    Route::get('/cetak/{id}', [AntrianDisplayController::class, 'cetak'])->name('cetak');
    Route::get('/display', [AntrianDisplayController::class, 'display'])->name('display');
    Route::get('/display/list', [AntrianDisplayController::class, 'displayList'])->name('display.list');
    Route::get('/display/next', [AntrianDisplayController::class, 'nextPanggilan'])->name('display.next');
});

// Petugas Kesehatan
Route::middleware('petugas.kesehatan.auth')->prefix('petugas/kesehatan')->name('petugas.kesehatan.')->group(function () {
    Route::get('/dashboard', [PetugasKesehatanController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [PetugasKesehatanController::class, 'laporan'])->name('laporan');
    Route::get('/pendaftaran/{pendaftaran}', [PetugasKesehatanController::class, 'show'])->name('show');
    Route::put('/pendaftaran/{pendaftaran}', [PetugasKesehatanController::class, 'update'])->name('update');
});

// Petugas Wawancara, Minat Bakat & Gaya Belajar
Route::middleware('petugas.wawancara.auth')->prefix('petugas/wawancara')->name('petugas.wawancara.')->group(function () {
    Route::get('/dashboard', [PetugasWawancaraController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [PetugasWawancaraController::class, 'laporan'])->name('laporan');
    Route::get('/pendaftaran/{pendaftaran}', [PetugasWawancaraController::class, 'show'])->name('show');
    Route::put('/pendaftaran/{pendaftaran}', [PetugasWawancaraController::class, 'update'])->name('update');
});

// Petugas Pembayaran
Route::middleware('petugas.pembayaran.auth')->prefix('petugas/pembayaran')->name('petugas.pembayaran.')->group(function () {
    Route::get('/dashboard', [PetugasPembayaranController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [PetugasPembayaranController::class, 'laporan'])->name('laporan');
    Route::delete('/riwayat/{riwayat}', [PetugasPembayaranController::class, 'destroyRiwayat'])->name('riwayat.destroy');
    Route::get('/pendaftaran/{pendaftaran}', [PetugasPembayaranController::class, 'show'])->name('show');
    Route::put('/pendaftaran/{pendaftaran}', [PetugasPembayaranController::class, 'update'])->name('update');
    Route::get('/pendaftaran/{pendaftaran}/kartu', [PetugasPembayaranController::class, 'kartu'])->name('kartu');
    Route::get('/riwayat/{riwayat}/bukti', [PetugasPembayaranController::class, 'bukti'])->name('riwayat.bukti');
});

// Petugas Pemesanan Seragam (Loket 5)
Route::middleware('petugas.seragam.auth')->prefix('petugas/seragam')->name('petugas.seragam.')->group(function () {
    Route::get('/dashboard', [PetugasSeragamController::class, 'index'])->name('dashboard');
    Route::get('/rekap-pembayaran', [PetugasSeragamController::class, 'rekapPembayaran'])->name('rekap-pembayaran');
    Route::get('/laporan', [PetugasSeragamController::class, 'laporan'])->name('laporan');
    Route::get('/manual', [PetugasSeragamController::class, 'createManual'])->name('manual');
    Route::post('/manual', [PetugasSeragamController::class, 'store'])->name('manual.store');
    Route::get('/cari-pendaftar', [PetugasSeragamController::class, 'cariPendaftar'])->name('cari-pendaftar');
    Route::get('/pendaftaran/{pendaftaran}', [PetugasSeragamController::class, 'show'])->name('show');
    Route::post('/pendaftaran/{pendaftaran}', [PetugasSeragamController::class, 'store'])->name('store');
    Route::get('/pesanan/{pesanan}/edit', [PetugasSeragamController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{pesanan}', [PetugasSeragamController::class, 'update'])->name('pesanan.update');
    Route::patch('/pesanan/{pesanan}/status', [PetugasSeragamController::class, 'updateStatus'])->name('pesanan.status');
    Route::delete('/pesanan/{pesanan}', [PetugasSeragamController::class, 'destroy'])->name('pesanan.destroy');
    Route::get('/pesanan/{pesanan}/bukti', [PetugasSeragamController::class, 'bukti'])->name('bukti');
    Route::post('/pesanan/{pesanan}/pembayaran', [PetugasSeragamController::class, 'storePembayaran'])->name('pembayaran.store');
    Route::delete('/pembayaran/{pembayaran}', [PetugasSeragamController::class, 'destroyPembayaran'])->name('pembayaran.destroy');

    // Pengaturan Point Item & Ukuran Seragam
    Route::get('/items', [PetugasSeragamController::class, 'items'])->name('items');
    Route::post('/items', [PetugasSeragamController::class, 'storeItem'])->name('items.store');
    Route::put('/items/{item}', [PetugasSeragamController::class, 'updateItem'])->name('items.update');
    Route::post('/items/{item}/toggle', [PetugasSeragamController::class, 'toggleItem'])->name('items.toggle');
    Route::delete('/items/{item}', [PetugasSeragamController::class, 'destroyItem'])->name('items.destroy');
});

// Petugas Tes Gaya Belajar & Matematika Dasar (Loket 6)
Route::middleware('petugas.tes.auth')->prefix('petugas/tes')->name('petugas.tes.')->group(function () {
    Route::get('/dashboard', [PetugasTesController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [PetugasTesController::class, 'laporan'])->name('laporan');
    Route::get('/pendaftaran/{pendaftaran}', [PetugasTesController::class, 'show'])->name('show');
    Route::put('/pendaftaran/{pendaftaran}', [PetugasTesController::class, 'update'])->name('update');
    Route::post('/pendaftaran/{pendaftaran}/reset', [PetugasTesController::class, 'reset'])->name('reset');
});

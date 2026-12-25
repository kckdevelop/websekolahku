<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" href="{{ $schoolSetting->favicon_url }}" type="image/png">
  <title>{{ trim(strip_tags(View::yieldContent('title', 'Admin'))) }} - Admin {{ $schoolSetting->nama_sekolah }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#f97316',
            secondary: '#ea580c',
          },
          fontSize: {
            'xxs': '0.65rem',
          },
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Inter', sans-serif; }

    /* Sidebar link base */
    .nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 10px;
      color: #94a3b8;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: background 0.2s, color 0.2s;
      width: 100%;
    }
    .nav-link:hover {
      background: rgba(255,255,255,0.08);
      color: #fff;
    }
    .nav-link.active {
      background: rgba(249,115,22,0.15);
      color: #f97316;
      font-weight: 600;
    }
    .nav-link .nav-icon {
      width: 18px;
      text-align: center;
      flex-shrink: 0;
    }
    .nav-label {
      display: inline-block;
      flex: 1;
    }
    .nav-section {
      font-size: 10px;
      font-weight: 700;
      color: #475569;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      padding: 16px 14px 6px;
    }

    /* ===== MOBILE RESPONSIVE ===== */
    #sidebar {
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    #sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      z-index: 35;
      backdrop-filter: blur(2px);
    }
    #sidebar-overlay.active { display: block; }
    #hamburger-btn {
      display: none;
    }

    @media (max-width: 768px) {
      #sidebar {
        transform: translateX(-100%);
      }
      #sidebar.open {
        transform: translateX(0);
      }
      #main-content {
        margin-left: 0 !important;
      }
      #hamburger-btn {
        display: flex;
      }
      #topbar-date {
        display: none;
      }
    }
  </style>
  <!-- Cropper CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
  @yield('styles')
</head>
<body style="background:#f1f5f9; min-height:100vh;">

<div style="display:flex; min-height:100vh;">

  {{-- ===================== SIDEBAR ===================== --}}
  <!-- Mobile overlay backdrop -->
  <div id="sidebar-overlay" onclick="closeSidebar()"></div>

  <aside id="sidebar" style="
    position: fixed;
    top: 0; left: 0;
    height: 100%;
    width: 256px;
    background: #0f172a;
    display: flex;
    flex-direction: column;
    z-index: 40;
    overflow: hidden;
  ">
    {{-- Logo --}}
    <a href="/" style="display:flex; align-items:center; gap:12px; padding:20px 24px; border-bottom:1px solid rgba(255,255,255,0.08); text-decoration:none;" class="group">
      <div style="width:38px; height:38px; background:#fff; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; overflow:hidden;">
        <img src="{{ $schoolSetting->logo_url }}" alt="Logo {{ $schoolSetting->singkatan }}" style="width:30px; height:30px; object-fit:contain;">
      </div>
      <div>
        <p style="color:#fff; font-weight:700; font-size:14px; line-height:1.2;">Admin Panel</p>
        <p style="color:#64748b; font-size:11px;">{{ $schoolSetting->singkatan }}</p>
      </div>
    </a>

    {{-- Navigation --}}
    <nav style="flex:1; padding:12px; overflow-y:auto; display:flex; flex-direction:column; gap:2px;">

      <a href="{{ route('admin.dashboard') }}"
         class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt nav-icon"></i>
        <span class="nav-label">Dashboard</span>
      </a>

      @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
      <p class="nav-section">Konten</p>

      {{-- Dropdown 1: Informasi --}}
      <div class="dropdown-container">
        <button type="button" class="nav-link w-full text-left dropdown-toggle {{ request()->routeIs('admin.berita.*', 'admin.prestasi.*', 'admin.download-file.*') ? 'active' : '' }}" onclick="toggleDropdown(this)">
          <i class="fas fa-newspaper nav-icon"></i>
          <span class="nav-label">Informasi Sekolah</span>
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->routeIs('admin.berita.*', 'admin.prestasi.*', 'admin.download-file.*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->routeIs('admin.berita.*', 'admin.prestasi.*', 'admin.download-file.*') ? '' : 'hidden' }}">
          <a href="{{ route('admin.berita.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Berita</span>
          </a>
          <a href="{{ route('admin.prestasi.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.prestasi.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Prestasi</span>
          </a>
          <a href="{{ route('admin.download-file.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.download-file.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Download File</span>
          </a>
        </div>
      </div>

      {{-- Dropdown 2: Galeri --}}
      <div class="dropdown-container">
        <button type="button" class="nav-link w-full text-left dropdown-toggle {{ request()->routeIs('admin.galeri_foto.*', 'admin.galeri_video.*') ? 'active' : '' }}" onclick="toggleDropdown(this)">
          <i class="fas fa-images nav-icon"></i>
          <span class="nav-label">Galeri Sekolah</span>
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->routeIs('admin.galeri_foto.*', 'admin.galeri_video.*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->routeIs('admin.galeri_foto.*', 'admin.galeri_video.*') ? '' : 'hidden' }}">
          <a href="{{ route('admin.galeri_foto.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.galeri_foto.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Galeri Foto</span>
          </a>
          <a href="{{ route('admin.galeri_video.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.galeri_video.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Galeri Video</span>
          </a>
        </div>
      </div>

      {{-- Dropdown 3: Tampilan Beranda --}}
      <div class="dropdown-container">
        <button type="button" class="nav-link w-full text-left dropdown-toggle {{ request()->routeIs('admin.hero.*', 'admin.sambutan.*', 'admin.testimoni.*', 'admin.jurusan.*', 'admin.mitra.*') ? 'active' : '' }}" onclick="toggleDropdown(this)">
          <i class="fas fa-sliders-h nav-icon"></i>
          <span class="nav-label">Tampilan Beranda</span>
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->routeIs('admin.hero.*', 'admin.sambutan.*', 'admin.testimoni.*', 'admin.jurusan.*', 'admin.mitra.*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->routeIs('admin.hero.*', 'admin.sambutan.*', 'admin.testimoni.*', 'admin.jurusan.*', 'admin.mitra.*') ? '' : 'hidden' }}">
          <a href="{{ route('admin.hero.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Hero Slideshow</span>
          </a>
          <a href="{{ route('admin.sambutan.edit') }}" class="nav-link py-2 {{ request()->routeIs('admin.sambutan.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Sambutan Kepala</span>
          </a>
          <a href="{{ route('admin.testimoni.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.testimoni.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Testimoni Alumni</span>
          </a>
          <a href="{{ route('admin.jurusan.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.jurusan.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Halaman Jurusan</span>
          </a>
          <a href="{{ route('admin.mitra.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.mitra.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Mitra Industri</span>
          </a>
        </div>
      </div>

      {{-- Dropdown 4: Bursa Kerja (BKK) --}}
      <div class="dropdown-container">
        <button type="button" class="nav-link w-full text-left dropdown-toggle {{ request()->routeIs('admin.bkk.*') ? 'active' : '' }}" onclick="toggleDropdown(this)">
          <i class="fas fa-briefcase nav-icon"></i>
          <span class="nav-label">Bursa Kerja (BKK)</span>
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->routeIs('admin.bkk.*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->routeIs('admin.bkk.*') ? '' : 'hidden' }}">
          <a href="{{ route('admin.bkk.setting') }}" class="nav-link py-2 {{ request()->routeIs('admin.bkk.setting') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Pengaturan BKK</span>
          </a>
          <a href="{{ route('admin.bkk.lowongan.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.bkk.lowongan.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Lowongan Kerja</span>
          </a>
        </div>
      </div>

      {{-- Dropdown 5: Teaching Factory (Tefa) --}}
      <div class="dropdown-container">
        <button type="button" class="nav-link w-full text-left dropdown-toggle {{ request()->routeIs('admin.tefa.*') ? 'active' : '' }}" onclick="toggleDropdown(this)">
          <i class="fas fa-industry nav-icon"></i>
          <span class="nav-label">Teaching Factory (Tefa)</span>
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->routeIs('admin.tefa.*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->routeIs('admin.tefa.*') ? '' : 'hidden' }}">
          <a href="{{ route('admin.tefa.setting') }}" class="nav-link py-2 {{ request()->routeIs('admin.tefa.setting') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Pengaturan Halaman</span>
          </a>
          <a href="{{ route('admin.tefa.products.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.tefa.products.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Produk Tefa</span>
          </a>
        </div>
      </div>

      {{-- Dropdown 6: Dojo SMK --}}
      <div class="dropdown-container">
        <button type="button" class="nav-link w-full text-left dropdown-toggle {{ request()->routeIs('admin.dojo.*') ? 'active' : '' }}" onclick="toggleDropdown(this)">
          <i class="fas fa-user-ninja nav-icon"></i>
          <span class="nav-label">Dojo SMK</span>
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->routeIs('admin.dojo.*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->routeIs('admin.dojo.*') ? '' : 'hidden' }}">
          <a href="{{ route('admin.dojo.setting') }}" class="nav-link py-2 {{ request()->routeIs('admin.dojo.setting') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Pengaturan Halaman</span>
          </a>
          <a href="{{ route('admin.dojo.photos.index') }}" class="nav-link py-2 {{ request()->routeIs('admin.dojo.photos.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Foto Kegiatan</span>
          </a>
        </div>
      </div>

      <p class="nav-section">Sistem</p>

      <a href="{{ route('admin.school-setting.edit') }}"
         class="nav-link {{ request()->routeIs('admin.school-setting.*') ? 'active' : '' }}">
        <i class="fas fa-school nav-icon"></i>
        <span class="nav-label">Identitas Sekolah</span>
      </a>

      <a href="{{ route('admin.nobox.edit') }}"
         class="nav-link {{ request()->routeIs('admin.nobox.*') ? 'active' : '' }}">
        <i class="fab fa-whatsapp nav-icon"></i>
        <span class="nav-label">Pengaturan WhatsApp</span>
      </a>

      <a href="{{ route('admin.wa-grup.index') }}"
         class="nav-link {{ request()->routeIs('admin.wa-grup.*') ? 'active' : '' }}">
        <i class="fas fa-paper-plane nav-icon"></i>
        <span class="nav-label">Kirim Link Grup WhatsApp</span>
      </a>

      <a href="{{ route('admin.users.index') }}"
         class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="fas fa-users-cog nav-icon"></i>
        <span class="nav-label">Kelola User</span>
      </a>

      <a href="{{ route('admin.database.index') }}"
         class="nav-link {{ request()->routeIs('admin.database.*') ? 'active' : '' }}">
        <i class="fas fa-database nav-icon"></i>
        <span class="nav-label">Backup &amp; Restore DB</span>
      </a>

      <a href="{{ route('admin.pesan.index') }}"
         class="nav-link {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}"
         style="position:relative;">
        <i class="fas fa-envelope nav-icon"></i>
        <span class="nav-label">Pesan Masuk</span>
        @php $totalPesan = \App\Models\Pesan::count(); @endphp
        @if($totalPesan > 0)
          <span style="background:#f97316; color:#fff; font-size:10px; border-radius:999px; padding:1px 7px; font-weight:700; flex-shrink:0;">{{ $totalPesan }}</span>
        @endif
      </a>
      @endif

      @if(in_array(auth()->user()->role, ['admin_pendaftaran', 'super_admin']))
      <p class="nav-section">SPMB</p>

      @php $spmbStatusContent = \App\Models\SpmbPageContent::getSingle(); @endphp
      <a href="{{ route('admin.spmb-status.edit') }}"
         class="nav-link {{ request()->routeIs('admin.spmb-status.*') ? 'active' : '' }}">
        <i class="fas fa-toggle-on nav-icon"></i>
        <span class="nav-label">Status Pendaftaran</span>
        @if ($spmbStatusContent->is_pendaftaran_open)
          <span style="background:#22c55e; color:#fff; font-size:10px; border-radius:999px; padding:1px 8px; font-weight:700; flex-shrink:0; margin-left:auto;">Buka</span>
        @else
          <span style="background:#ef4444; color:#fff; font-size:10px; border-radius:999px; padding:1px 8px; font-weight:700; flex-shrink:0; margin-left:auto;">Tutup</span>
        @endif
      </a>

      <a href="{{ route('admin.spmb-halaman.edit') }}"
         class="nav-link {{ request()->routeIs('admin.spmb-halaman.*') ? 'active' : '' }}">
        <i class="fas fa-sliders-h nav-icon"></i>
        <span class="nav-label">Konten Halaman SPMB</span>
      </a>

      <a href="{{ route('admin.gelombang.index') }}"
         class="nav-link {{ request()->routeIs('admin.gelombang.*') ? 'active' : '' }}">
        <i class="fas fa-layer-group nav-icon"></i>
        <span class="nav-label">Atur Gelombang</span>
      </a>

      {{-- Dropdown: Manajemen PPDB --}}
      <div class="dropdown-container">
        <button type="button"
          class="nav-link w-full text-left dropdown-toggle {{ request()->routeIs('admin.pendaftaran.*', 'admin.akun-pendaftar.*', 'admin.petugas-wawancara.*', 'admin.soal-matematika.*', 'admin.download.*', 'admin.reset.*') ? 'active' : '' }}"
          onclick="toggleDropdown(this)">
          <i class="fas fa-school nav-icon"></i>
          <span class="nav-label">Manajemen PPDB</span>
          @php $pendingPpdb = \App\Models\Pendaftaran::where('status','pending')->count(); @endphp
          @if($pendingPpdb > 0)
            <span style="background:#ef4444; color:#fff; font-size:10px; border-radius:999px; padding:1px 7px; font-weight:700; flex-shrink:0;">{{ $pendingPpdb }}</span>
          @endif
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->routeIs('admin.pendaftaran.*', 'admin.akun-pendaftar.*', 'admin.petugas-wawancara.*', 'admin.soal-matematika.*', 'admin.download.*', 'admin.reset.*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->routeIs('admin.pendaftaran.*', 'admin.akun-pendaftar.*', 'admin.petugas-wawancara.*', 'admin.soal-matematika.*', 'admin.download.*', 'admin.reset.*') ? '' : 'hidden' }}">

          <a href="{{ route('admin.pendaftaran.index') }}"
             class="nav-link py-2 {{ (request()->routeIs('admin.pendaftaran.*') && !request()->routeIs('admin.pendaftaran.laporan') && !request()->routeIs('admin.pendaftaran.statistik')) ? 'active' : '' }}"
             style="position:relative;">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Pendaftaran</span>
            @php $pending = \App\Models\Pendaftaran::where('status','pending')->count(); @endphp
            @if($pending > 0)
              <span style="background:#ef4444; color:#fff; font-size:10px; border-radius:999px; padding:1px 7px; font-weight:700; flex-shrink:0;">{{ $pending }}</span>
            @endif
          </a>

          <a href="{{ route('admin.akun-pendaftar.index') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.akun-pendaftar.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Akun &amp; Form Pendaftar</span>
          </a>

          <a href="{{ route('admin.petugas-wawancara.index') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.petugas-wawancara.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Petugas Pewawancara</span>
          </a>

          <a href="{{ route('admin.soal-matematika.index') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.soal-matematika.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Soal Matematika Dasar</span>
          </a>

          <a href="{{ route('admin.pendaftaran.laporan') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.pendaftaran.laporan') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Laporan Pendaftaran</span>
          </a>

          <a href="{{ route('admin.pendaftaran.statistik') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.pendaftaran.statistik') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Laporan &amp; Statistik</span>
          </a>

          <a href="{{ route('admin.download.pendaftaran') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.download.pendaftaran') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Download Excel</span>
          </a>

          <a href="{{ route('admin.reset.index') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.reset.*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Reset Pendaftaran</span>
          </a>

        </div>
      </div>
      @endif

      @if(in_array(auth()->user()->role, ['admin', 'admin_pendaftaran', 'super_admin']))
      <p class="nav-section">Antrian PPDB</p>

      <div class="dropdown-container">
        <button type="button"
          class="nav-link w-full text-left dropdown-toggle {{ request()->routeIs('admin.antrian.*') ? 'active' : '' }}"
          onclick="toggleDropdown(this)">
          <i class="fas fa-ticket-alt nav-icon"></i>
          <span class="nav-label">Kelola Antrian</span>
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->routeIs('admin.antrian.*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->routeIs('admin.antrian.*') ? '' : 'hidden' }}">
          <a href="{{ route('admin.antrian.index') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.antrian.index') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Unit, Loket &amp; Display</span>
          </a>
          <a href="{{ route('admin.antrian.laporan') }}"
             class="nav-link py-2 {{ request()->routeIs('admin.antrian.laporan') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Laporan Antrian</span>
          </a>
          <a href="{{ route('antrian.display') }}" target="_blank" class="nav-link py-2">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Buka Layar Display TV</span>
          </a>
          <a href="{{ route('antrian.ambil') }}" target="_blank" class="nav-link py-2">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Buka Kiosk Antrian</span>
          </a>
        </div>
      </div>
      @endif

      @if(in_array(auth()->user()->role, ['super_admin', 'admin']))
      <p class="nav-section">Ketugasan Petugas PPDB</p>

      {{-- Dropdown: Meja & Loket Petugas --}}
      <div class="dropdown-container">
        <button type="button" class="nav-link w-full text-left dropdown-toggle {{ request()->is('petugas*') ? 'active' : '' }}" onclick="toggleDropdown(this)">
          <i class="fas fa-clipboard-check nav-icon"></i>
          <span class="nav-label">Meja &amp; Loket Petugas</span>
          <i class="fas fa-chevron-right dropdown-chevron text-xs transition-transform duration-200 ml-auto {{ request()->is('petugas*') ? 'rotate-90' : '' }}"></i>
        </button>
        <div class="dropdown-menu pl-4 space-y-1 mt-1 transition-all duration-300 {{ request()->is('petugas*') ? '' : 'hidden' }}">
          <a href="{{ route('petugas.pendaftar') }}" class="nav-link py-2 {{ request()->routeIs('petugas.pendaftar*') || request()->is('petugas/pendaftaran*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Loket Pendaftaran &amp; Berkas</span>
          </a>
          <a href="{{ route('petugas.kesehatan.dashboard') }}" class="nav-link py-2 {{ request()->is('petugas/kesehatan*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Pemeriksaan UKS &amp; Kesehatan</span>
          </a>
          <a href="{{ route('petugas.wawancara.dashboard') }}" class="nav-link py-2 {{ request()->is('petugas/wawancara*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Wawancara &amp; Minat Bakat</span>
          </a>
          <a href="{{ route('petugas.pembayaran.dashboard') }}" class="nav-link py-2 {{ request()->is('petugas/pembayaran*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Kasir &amp; Pembayaran</span>
          </a>
          <a href="{{ route('petugas.seragam.dashboard') }}" class="nav-link py-2 {{ request()->is('petugas/seragam*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Pemesanan Seragam</span>
          </a>
          <a href="{{ route('petugas.tes.dashboard') }}" class="nav-link py-2 {{ request()->is('petugas/tes*') ? 'active' : '' }}">
            <i class="far fa-circle nav-icon text-xxs scale-75"></i>
            <span class="nav-label text-xs">Tes Gaya Belajar &amp; MTK</span>
          </a>
        </div>
      </div>
      @endif

      <p class="nav-section">Website</p>

      <a href="{{ url('/') }}" target="_blank" class="nav-link">
        <i class="fas fa-external-link-alt nav-icon"></i>
        <span class="nav-label">Lihat Website</span>
      </a>

    </nav>

    {{-- User Info --}}
    <div style="border-top:1px solid rgba(255,255,255,0.08); padding:16px;">
      <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
        <div style="width:36px; height:36px; background:rgba(249,115,22,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
          <i class="fas fa-user" style="color:#f97316; font-size:13px;"></i>
        </div>
        <div style="flex:1; min-width:0;">
          <p style="color:#fff; font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ auth()->user()->name }}</p>
          <p style="color:#64748b; font-size:11px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ auth()->user()->email }}</p>
          <div style="margin-top:2px;">
            <span style="font-size:10px; padding:1px 6px; border-radius:4px; font-weight:600;
              @if(auth()->user()->role === 'super_admin') background:rgba(168,85,247,0.2); color:#c084fc;
              @elseif(auth()->user()->role === 'admin') background:rgba(249,115,22,0.2); color:#fb923c;
              @else background:rgba(59,130,246,0.2); color:#60a5fa;
              @endif">
              {{ auth()->user()->role === 'super_admin' ? 'Super Administrator' : (auth()->user()->role === 'admin' ? 'Administrator' : 'Admin Pendaftaran') }}
            </span>
          </div>
        </div>
      </div>
      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" style="
          width:100%;
          display:flex;
          align-items:center;
          justify-content:center;
          gap:8px;
          padding:8px 16px;
          background:rgba(239,68,68,0.1);
          color:#f87171;
          border:none;
          border-radius:8px;
          font-size:13px;
          font-weight:500;
          cursor:pointer;
          transition:background 0.2s;
        "
        onmouseover="this.style.background='rgba(239,68,68,0.2)'"
        onmouseout="this.style.background='rgba(239,68,68,0.1)'">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
    </div>
  </aside>

  {{-- ===================== MAIN CONTENT ===================== --}}
  <div id="main-content" style="flex:1; min-width:0; margin-left:256px; display:flex; flex-direction:column; min-height:100vh;">

    {{-- Topbar --}}
    <header style="
      position:sticky;
      top:0;
      z-index:30;
      background:#fff;
      border-bottom:1px solid #e2e8f0;
      box-shadow:0 1px 3px rgba(0,0,0,0.06);
      padding:14px 20px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
    ">
      <div style="display:flex; align-items:center; gap:12px; min-width:0;">
        <!-- Hamburger button (mobile only) -->
        <button id="hamburger-btn" onclick="toggleSidebar()"
          style="width:38px; height:38px; border:none; background:#f1f5f9; border-radius:8px; cursor:pointer; align-items:center; justify-content:center; flex-shrink:0; color:#1e293b;"
          aria-label="Buka menu">
          <i class="fas fa-bars" style="font-size:16px;"></i>
        </button>
        <div style="min-width:0;">
          <h1 style="font-size:17px; font-weight:700; color:#1e293b; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">@yield('title', 'Dashboard')</h1>
          <p style="font-size:12px; color:#94a3b8; margin:2px 0 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">@yield('subtitle', 'Panel Manajemen SMK Muhammadiyah 1 Bantul')</p>
        </div>
      </div>
      <div id="topbar-date" style="display:flex; align-items:center; gap:12px; flex-shrink:0;">
        <span style="font-size:13px; color:#94a3b8;">{{ now()->translatedFormat('d F Y') }}</span>
        <div style="width:8px; height:8px; background:#22c55e; border-radius:50%;"></div>
        <span style="font-size:12px; color:#64748b;">Online</span>
      </div>
    </header>

    {{-- Flash Messages + Content --}}
    <main style="flex:1; min-width:0; padding:24px;">
      @if(session('success'))
        <div style="display:flex; align-items:center; gap:12px; background:#f0fdf4; border:1px solid #bbf7d0; color:#16a34a; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:14px;">
          <i class="fas fa-check-circle"></i>
          <span style="flex:1;">{{ session('success') }}</span>
          <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#16a34a; cursor:pointer; font-size:16px;">&times;</button>
        </div>
      @endif
      @if(session('error'))
        <div style="display:flex; align-items:center; gap:12px; background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:14px;">
          <i class="fas fa-exclamation-circle"></i>
          <span style="flex:1;">{{ session('error') }}</span>
          <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#dc2626; cursor:pointer; font-size:16px;">&times;</button>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

</div>

<script>
  function toggleDropdown(button) {
    const container = button.closest('.dropdown-container');
    const menu = container.querySelector('.dropdown-menu');
    const chevron = container.querySelector('.dropdown-chevron');
    
    if (menu.classList.contains('hidden')) {
      menu.classList.remove('hidden');
      chevron.classList.add('rotate-90');
    } else {
      menu.classList.add('hidden');
      chevron.classList.remove('rotate-90');
    }
  }

  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('active');
  }

  function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
  }

  // Auto-close sidebar on nav link click (mobile)
  document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;
    sidebar.querySelectorAll('a.nav-link').forEach(function(link) {
      link.addEventListener('click', function() {
        if (window.innerWidth <= 768) closeSidebar();
      });
    });
  });
</script>

  <!-- Global Cropper Modal -->
  <div id="cropper-modal" style="display: none;" class="fixed inset-0 z-[9999] items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
      <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-bold text-slate-800 flex items-center gap-2">
          <i class="fas fa-crop-alt text-primary text-lg"></i> Atur & Potong Foto
        </h3>
        <button type="button" onclick="closeCropperModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
      </div>
      <div class="p-6 flex-grow overflow-hidden flex flex-col md:flex-row gap-6">
        <div class="flex-grow max-h-[50vh] md:max-h-[60vh] bg-slate-900 flex items-center justify-center overflow-hidden rounded-xl border border-slate-100 relative min-h-[250px]">
          <img id="cropper-image" src="" class="max-w-full max-h-full block">
        </div>
        <div class="flex flex-row md:flex-col justify-center gap-3 flex-shrink-0">
          <button type="button" id="crop-rotate-left" class="w-12 h-12 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" title="Putar Kiri"><i class="fas fa-rotate-left"></i></button>
          <button type="button" id="crop-rotate-right" class="w-12 h-12 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" title="Putar Kanan"><i class="fas fa-rotate-right"></i></button>
          <button type="button" id="crop-zoom-in" class="w-12 h-12 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" title="Perbesar"><i class="fas fa-search-plus"></i></button>
          <button type="button" id="crop-zoom-out" class="w-12 h-12 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" title="Perkecil"><i class="fas fa-search-minus"></i></button>
          <button type="button" id="crop-reset" class="w-12 h-12 rounded-xl bg-slate-100 hover:bg-slate-200 text-red-600 flex items-center justify-center transition" title="Reset"><i class="fas fa-history"></i></button>
        </div>
      </div>
      <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-3 bg-slate-50">
        <button type="button" onclick="closeCropperModal()" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold rounded-xl text-sm transition">Batal</button>
        <button type="button" onclick="useOriginalImage()" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold rounded-xl text-sm transition border border-slate-200">Gunakan Asli</button>
        <button type="button" id="crop-save-btn" class="px-5 py-2.5 bg-primary hover:bg-secondary text-white font-semibold rounded-xl text-sm transition shadow-lg shadow-primary/30">Potong & Simpan</button>
      </div>
    </div>
  </div>

  <!-- Cropper JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
  <script>
    let currentFileInput = null;
    let cropperInstance = null;
    let originalFile = null;

    document.addEventListener('change', function(e) {
      if (e.target && e.target.type === 'file' && e.target.accept && e.target.accept.includes('image')) {
        // Prevent intercepting if we explicitly set data-skip-crop="true"
        if (e.target.getAttribute('data-skip-crop') === 'true') return;
        
        const file = e.target.files[0];
        if (file) {
          // If it's already a cropped file generated by our script, don't crop again
          if (file.name.includes('(cropped)')) return;

          currentFileInput = e.target;
          originalFile = file;
          
          const reader = new FileReader();
          reader.onload = function(event) {
            openCropperModal(event.target.result);
          };
          reader.readAsDataURL(file);
        }
      }
    });

    function openCropperModal(imageSrc) {
      const modal = document.getElementById('cropper-modal');
      const image = document.getElementById('cropper-image');
      image.src = imageSrc;
      modal.style.display = 'flex';

      let aspectRatio = NaN;
      if (currentFileInput) {
        const ratioAttr = currentFileInput.getAttribute('data-aspect-ratio');
        if (ratioAttr) {
          try {
            aspectRatio = eval(ratioAttr);
          } catch(err) {
            aspectRatio = NaN;
          }
        }
      }

      if (cropperInstance) {
        cropperInstance.destroy();
      }

      cropperInstance = new Cropper(image, {
        aspectRatio: aspectRatio,
        viewMode: 1,
        autoCropArea: 0.9,
        responsive: true,
      });
    }

    function closeCropperModal() {
      useOriginalImage();
    }

    function useOriginalImage() {
      document.getElementById('cropper-modal').style.display = 'none';
      if (cropperInstance) {
        cropperInstance.destroy();
        cropperInstance = null;
      }
      
      // Update local preview if previewImage function exists on the view
      if (currentFileInput) {
        const fileLabel = document.getElementById('file-label');
        if (fileLabel) {
          fileLabel.textContent = originalFile.name;
        }
        
        // Find preview image element if present in current context
        const previewImg = document.getElementById('image-preview') || currentFileInput.closest('form')?.querySelector('#image-preview');
        const previewContainer = document.getElementById('preview-container') || currentFileInput.closest('form')?.querySelector('#preview-container');
        
        if (previewImg) {
          previewImg.src = URL.createObjectURL(originalFile);
        }
        if (previewContainer) {
          previewContainer.classList.remove('hidden');
        }
      }
      currentFileInput = null;
    }

    document.getElementById('crop-rotate-left')?.addEventListener('click', () => cropperInstance?.rotate(-90));
    document.getElementById('crop-rotate-right')?.addEventListener('click', () => cropperInstance?.rotate(90));
    document.getElementById('crop-zoom-in')?.addEventListener('click', () => cropperInstance?.zoom(0.1));
    document.getElementById('crop-zoom-out')?.addEventListener('click', () => cropperInstance?.zoom(-0.1));
    document.getElementById('crop-reset')?.addEventListener('click', () => cropperInstance?.reset());

    document.getElementById('crop-save-btn')?.addEventListener('click', function() {
      if (!cropperInstance || !currentFileInput) return;

      cropperInstance.getCroppedCanvas({
        maxWidth: 1600,
        maxHeight: 1600,
        imageSmoothingEnabled: true,
        imageSmoothingQuality: 'high',
      }).toBlob((blob) => {
        if (!blob) return;

        // Clean original filename extension and append '(cropped)'
        const nameParts = originalFile.name.split('.');
        const ext = nameParts.pop();
        const baseName = nameParts.join('.');
        const newName = `${baseName}_(cropped).${ext}`;

        const croppedFile = new File([blob], newName, {
          type: originalFile.type,
          lastModified: Date.now()
        });

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(croppedFile);
        
        const oldFileInput = currentFileInput;
        currentFileInput = null;
        oldFileInput.files = dataTransfer.files;

        // Update preview elements
        const previewImg = document.getElementById('image-preview') || oldFileInput.closest('form')?.querySelector('#image-preview');
        const previewContainer = document.getElementById('preview-container') || oldFileInput.closest('form')?.querySelector('#preview-container');
        const fileLabel = document.getElementById('file-label') || oldFileInput.closest('form')?.querySelector('#file-label');

        if (previewImg) {
          previewImg.src = URL.createObjectURL(croppedFile);
        }
        if (previewContainer) {
          previewContainer.classList.remove('hidden');
        }
        if (fileLabel) {
          fileLabel.textContent = newName;
        }

        document.getElementById('cropper-modal').style.display = 'none';
        if (cropperInstance) {
          cropperInstance.destroy();
          cropperInstance = null;
        }
      }, originalFile.type, 0.9);
    });
  </script>

  @yield('scripts')
</body>
</html>

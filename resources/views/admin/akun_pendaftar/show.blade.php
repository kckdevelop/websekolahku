@extends('layouts.admin')
@section('title', 'Detail Akun & Form Pendaftar')
@section('subtitle', 'Informasi akun pendaftar dan rincian data pengisian formulir')

@section('content')
@php $form = $siswaAkun->pendaftaran; @endphp

<div class="max-w-6xl space-y-6">

  <div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.akun-pendaftar.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
      <i class="fas fa-arrow-left"></i> Kembali ke Daftar Akun
    </a>

    <div class="flex flex-wrap items-center gap-2">
      @if($form)
        <a href="{{ route('admin.pendaftaran.show', $form->id) }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition-colors">
          <i class="fas fa-external-link-alt"></i> Buka di Data Pendaftaran
        </a>
        <a href="{{ route('admin.pendaftaran.cetak', $form->id) }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary hover:bg-secondary text-white text-xs font-semibold rounded-xl transition-colors">
          <i class="fas fa-print"></i> Cetak Formulir
        </a>
      @endif

      <form action="{{ route('admin.akun-pendaftar.destroy', $siswaAkun->id) }}" method="POST"
            onsubmit="return confirm('Hapus akun WA {{ $siswaAkun->no_wa }}? Siswa harus mendaftar ulang untuk membuat akun baru.');"
            class="inline">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl transition-colors">
          <i class="fas fa-trash-alt"></i> Hapus Akun
        </button>
      </form>
    </div>
  </div>

  {{-- Informasi Akun --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
      <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
        <i class="fas fa-user-shield text-primary"></i> Informasi Akun Pendaftar
      </h2>
      @if($siswaAkun->is_verified)
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
          <i class="fas fa-check-circle mr-1"></i> WA Terverifikasi
        </span>
      @else
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
          <i class="fas fa-clock mr-1"></i> Belum Verifikasi OTP
        </span>
      @endif
    </div>

    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-xs">
      <div>
        <span class="text-slate-400 uppercase font-semibold block mb-1">No. WhatsApp</span>
        <span class="font-mono font-bold text-slate-800 text-sm">{{ $siswaAkun->no_wa }}</span>
      </div>
      <div>
        <span class="text-slate-400 uppercase font-semibold block mb-1">Tahun Aktif</span>
        <span class="font-bold text-slate-800 text-sm">{{ $siswaAkun->tahun_aktif ?? '-' }}</span>
      </div>
      <div>
        <span class="text-slate-400 uppercase font-semibold block mb-1">Tanggal Buat Akun</span>
        <span class="font-semibold text-slate-700">{{ $siswaAkun->created_at ? $siswaAkun->created_at->format('d M Y, H:i') : '-' }}</span>
      </div>
      <div>
        <span class="text-slate-400 uppercase font-semibold block mb-1">Status Pengisian Form</span>
        @if($form)
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700 font-semibold">
            Sudah Mengisi Form ({{ $form->created_at->format('d/m/Y H:i') }})
          </span>
        @else
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500 font-semibold">
            Belum Mengisi Form
          </span>
        @endif
      </div>
    </div>
  </div>

  {{-- Data Pengisian Form --}}
  @if($form)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      {{-- Identitas & Pilihan Jurusan --}}
      <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fas fa-id-card text-blue-600"></i> Data Identitas Calon Siswa
            </h3>
            <span class="font-mono text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">{{ $form->no_daftar }}</span>
          </div>
          <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
              <span class="text-slate-400 block">Nama Lengkap</span>
              <span class="font-bold text-slate-800 text-sm">{{ $form->nama_lengkap }}</span>
            </div>
            <div>
              <span class="text-slate-400 block">Gelombang / Status</span>
              <span class="font-semibold text-slate-700">{{ $form->gelombang ?? '-' }}</span>
              <span class="ml-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 uppercase">{{ $form->status }}</span>
            </div>
            <div>
              <span class="text-slate-400 block">Tempat, Tanggal Lahir</span>
              <span class="font-semibold text-slate-700">{{ $form->tempat_lahir }}, {{ $form->tanggal_lahir ? \Carbon\Carbon::parse($form->tanggal_lahir)->format('d M Y') : '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 block">Jenis Kelamin / Agama</span>
              <span class="font-semibold text-slate-700">{{ $form->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }} • {{ ucfirst($form->agama ?? '-') }}</span>
            </div>
            <div>
              <span class="text-slate-400 block">No. HP Siswa</span>
              <span class="font-mono font-semibold text-slate-700">{{ $form->no_hp_siswa ?? '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 block">Asal Sekolah</span>
              <span class="font-semibold text-slate-700">{{ $form->asal_sekolah ?? '-' }}</span>
            </div>
            <div class="sm:col-span-2">
              <span class="text-slate-400 block">Alamat Sekolah</span>
              <span class="font-semibold text-slate-700">{{ $form->alamat_sekolah ?? '-' }}</span>
            </div>
            <div class="sm:col-span-2">
              <span class="text-slate-400 block">Prestasi</span>
              <span class="font-semibold text-slate-700">{{ $form->prestasi ?: '-' }}</span>
            </div>
          </div>
        </div>

        {{-- Data Orang Tua --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fas fa-users text-emerald-600"></i> Data Orang Tua / Wali
            </h3>
          </div>
          <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
              <span class="text-slate-400 block">Nama Ayah</span>
              <span class="font-bold text-slate-800">{{ $form->nama_ayah ?? '-' }}</span>
              <span class="block text-slate-500">Pekerjaan: {{ $form->pekerjaan_ayah ?? '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 block">Nama Ibu</span>
              <span class="font-bold text-slate-800">{{ $form->nama_ibu ?? '-' }}</span>
              <span class="block text-slate-500">Pekerjaan: {{ $form->pekerjaan_ibu ?? '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 block">No. HP Orang Tua / Wali</span>
              <span class="font-mono font-semibold text-slate-700">{{ $form->no_hp_ortu ?? '-' }}</span>
            </div>
          </div>
        </div>

        {{-- Alamat --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fas fa-map-marker-alt text-rose-500"></i> Alamat Asal &amp; Alamat Tinggal
            </h3>
          </div>
          <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs">
            <div>
              <span class="text-slate-400 font-semibold uppercase block mb-1">Alamat Asal (KK)</span>
              <p class="text-slate-700 leading-relaxed">
                {{ collect([$form->jalan_asal, $form->dusun_asal, ($form->rt_asal ? 'RT ' . $form->rt_asal : null), ($form->rw_asal ? 'RW ' . $form->rw_asal : null), $form->desa_asal, $form->kecamatan_asal, $form->kabupaten_asal, $form->provinsi_asal])->filter()->implode(', ') ?: '-' }}
              </p>
            </div>
            <div>
              <span class="text-slate-400 font-semibold uppercase block mb-1">Alamat Tinggal Sekarang</span>
              <p class="text-slate-700 leading-relaxed">
                {{ collect([$form->jalan_tinggal, $form->dusun_tinggal, ($form->rt_tinggal ? 'RT ' . $form->rt_tinggal : null), ($form->rw_tinggal ? 'RW ' . $form->rw_tinggal : null), $form->desa_tinggal, $form->kecamatan_tinggal, $form->kabupaten_tinggal, $form->provinsi_tinggal])->filter()->implode(', ') ?: '-' }}
              </p>
            </div>
          </div>
        </div>
      </div>

      {{-- Sidebar Kanan: Pilihan Jurusan & Berkas --}}
      <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fas fa-graduation-cap text-indigo-600"></i> Pilihan Jurusan
            </h3>
          </div>
          <div class="p-5 space-y-3 text-xs">
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-blue-50/70">
              <span class="text-slate-600 font-medium">Pilihan 1</span>
              <span class="font-bold text-blue-700">{{ $form->pil1 ?? '-' }}</span>
            </div>
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50">
              <span class="text-slate-600 font-medium">Pilihan 2</span>
              <span class="font-bold text-slate-700">{{ $form->pil2 ?? '-' }}</span>
            </div>
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50">
              <span class="text-slate-600 font-medium">Pilihan 3</span>
              <span class="font-bold text-slate-700">{{ $form->pil3 ?? '-' }}</span>
            </div>
            @if($form->diterima_di_jurusan)
              <div class="flex items-center justify-between p-2.5 rounded-xl bg-emerald-50 border border-emerald-200">
                <span class="text-emerald-700 font-semibold">Diterima di</span>
                <span class="font-bold text-emerald-800">{{ $form->diterima_di_jurusan }}</span>
              </div>
            @endif
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
          <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fas fa-folder-open text-amber-600"></i> Berkas Pendaftaran
            </h3>
          </div>
          <div class="p-5 space-y-3 text-xs">
            <div class="flex items-center justify-between">
              <span class="text-slate-600">Foto Siswa</span>
              @if($form->foto_siswa)
                <a href="{{ asset('storage/' . $form->foto_siswa) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">Lihat File</a>
              @else
                <span class="text-slate-400">Belum ada</span>
              @endif
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-600">Akta Kelahiran</span>
              @if($form->foto_akta)
                <a href="{{ asset('storage/' . $form->foto_akta) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">Lihat File</a>
              @else
                <span class="text-slate-400">Belum diunggah</span>
              @endif
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-600">Kartu Keluarga (KK)</span>
              @if($form->foto_kk)
                <a href="{{ asset('storage/' . $form->foto_kk) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">Lihat File</a>
              @else
                <span class="text-slate-400">Belum diunggah</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  @else
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-10 text-center">
      <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center mx-auto mb-3">
        <i class="fas fa-file-circle-question text-2xl"></i>
      </div>
      <h3 class="text-sm font-bold text-slate-800">Belum Mengisi Formulir Pendaftaran</h3>
      <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
        Akun dengan nomor WhatsApp <strong class="font-mono text-slate-700">{{ $siswaAkun->no_wa }}</strong> sudah terdaftar, namun calon siswa belum mengirimkan formulir pendaftaran PPDB.
      </p>
    </div>
  @endif

</div>
@endsection


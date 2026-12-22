@extends('layouts.petugas')
@section('title', 'Laporan Tes Gaya Belajar & Matematika Dasar')
@section('subtitle', 'Rekapitulasi hasil Tes Gaya Belajar (Visual, Auditori, Kinestetik) & Tes Matematika Dasar calon siswa')

@section('content')
<div class="space-y-6">

  {{-- Stats Cards (Hidden on print) --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 no-print">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Total Pendaftar</span>
        <span class="text-2xl font-bold text-slate-800 mt-1 block">{{ $totalAll }}</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
        <i class="fas fa-users"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Belum Tes Lengkap</span>
        <span class="text-2xl font-bold text-amber-600 mt-1 block">{{ $totalBelum }}</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
        <i class="fas fa-hourglass-half"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Selesai Kedua Tes</span>
        <span class="text-2xl font-bold text-emerald-600 mt-1 block">{{ $totalSudah }}</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
        <i class="fas fa-check-circle"></i>
      </div>
    </div>
  </div>

  {{-- Filters Form (Hidden on print) --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
    <form method="GET" action="{{ route('petugas.tes.laporan') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
      <div>
        <select name="gelombang" class="text-xs border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-100 bg-white text-slate-600">
          <option value="">-- Semua Gelombang --</option>
          @foreach($gelombangs as $gel)
            <option value="{{ $gel->nama_gelombang }}" {{ request('gelombang') === $gel->nama_gelombang ? 'selected' : '' }}>
              {{ $gel->nama_gelombang }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <select name="gaya_belajar_tipe" class="text-xs border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-100 bg-white text-slate-600">
          <option value="">-- Semua Gaya Belajar --</option>
          <option value="visual" {{ request('gaya_belajar_tipe') === 'visual' ? 'selected' : '' }}>Visual</option>
          <option value="auditori" {{ request('gaya_belajar_tipe') === 'auditori' ? 'selected' : '' }}>Auditori</option>
          <option value="kinestetik" {{ request('gaya_belajar_tipe') === 'kinestetik' ? 'selected' : '' }}>Kinestetik</option>
        </select>
      </div>

      <div>
        <select name="status" class="text-xs border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-100 bg-white text-slate-600">
          <option value="">-- Status Tes --</option>
          <option value="sudah" {{ request('status') === 'sudah' ? 'selected' : '' }}>Selesai Kedua Tes</option>
          <option value="gaya_belajar" {{ request('status') === 'gaya_belajar' ? 'selected' : '' }}>Baru Gaya Belajar</option>
          <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Tes Lengkap</option>
        </select>
      </div>

      <div class="relative">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / no daftar..."
               class="pl-8 pr-4 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-100 w-52 bg-white text-slate-700">
        <i class="fas fa-search absolute left-3 top-2.5 text-slate-400 text-xs"></i>
      </div>

      <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
        Filter
      </button>

      @if(request('gelombang') || request('status') || request('gaya_belajar_tipe') || request('search'))
        <a href="{{ route('petugas.tes.laporan') }}" class="text-xs text-rose-500 hover:text-rose-700 font-semibold">
          Reset
        </a>
      @endif
    </form>

    <div>
      <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition flex items-center gap-2 shadow-md shadow-indigo-600/10">
        <i class="fas fa-print"></i> Cetak Laporan
      </button>
    </div>
  </div>

  {{-- Print Header --}}
  <div class="print-only mb-6" style="display: none;">
    <div class="text-center space-y-1 pb-4 border-b-2 border-slate-800">
      <h2 class="text-lg font-bold uppercase tracking-wider text-slate-900">Laporan Hasil Tes Gaya Belajar &amp; Matematika Dasar</h2>
      <h3 class="text-md font-bold text-slate-700">{{ strtoupper($schoolSetting->nama_sekolah ?? 'SMK MUHAMMADIYAH 1 BANTUL') }}</h3>
      <p class="text-xs text-slate-500">
        @if(request('gelombang')) {{ request('gelombang') }} @else Semua Gelombang @endif
        | Gaya Belajar: {{ request('gaya_belajar_tipe') ? strtoupper(request('gaya_belajar_tipe')) : 'Semua' }}
        | Cetak: {{ now()->translatedFormat('d F Y H:i') }}
      </p>
    </div>
  </div>

  {{-- Table --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden print-w-full">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-slate-700">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xxs uppercase tracking-wider font-bold">
            <th class="py-3 px-4">#</th>
            <th class="py-3 px-4">No Daftar</th>
            <th class="py-3 px-4">Nama Siswa</th>
            <th class="py-3 px-4">Asal Sekolah</th>
            <th class="py-3 px-4">Gaya Belajar</th>
            <th class="py-3 px-4">Minat / Cita-Cita</th>
            <th class="py-3 px-4 text-center">Skor MTK</th>
            <th class="py-3 px-4">Keterangan Hasil Tes</th>
            <th class="py-3 px-4">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50 text-xs">
          @forelse($pendaftarans as $index => $p)
          <tr class="hover:bg-slate-50/50">
            <td class="py-3 px-4 text-slate-400">{{ $index + 1 }}</td>
            <td class="py-3 px-4 font-mono font-bold text-blue-600">{{ $p->no_daftar }}</td>
            <td class="py-3 px-4 font-bold text-slate-800">{{ $p->nama_lengkap }}</td>
            <td class="py-3 px-4 text-slate-600">{{ $p->asal_sekolah ?? '-' }}</td>
            <td class="py-3 px-4">
              @if($p->gaya_belajar_verified_at)
                <span class="font-bold text-indigo-700 uppercase">{{ $p->gaya_belajar_tipe }}</span>
              @else
                <span class="text-slate-400 italic">-</span>
              @endif
            </td>
            <td class="py-3 px-4 text-slate-600">{{ $p->gaya_belajar_minat_bakat ?? '-' }}</td>
            <td class="py-3 px-4 text-center font-bold">
              @if($p->matematika_verified_at)
                {{ $p->matematika_skor }}
                @if(!is_null($p->matematika_benar) && !is_null($p->matematika_total))
                  <span class="font-normal text-xxs text-slate-400">({{ $p->matematika_benar }}/{{ $p->matematika_total }})</span>
                @endif
              @else
                <span class="text-slate-400 italic">-</span>
              @endif
            </td>
            <td class="py-3 px-4">
              @if($p->matematika_verified_at)
                @php
                  $mtkSkor = (int) $p->matematika_skor;
                  if ($mtkSkor >= 85) {
                      $mtkKategori = 'Sangat Baik';
                      $mtkClass = 'bg-emerald-100 text-emerald-700';
                  } elseif ($mtkSkor >= 70) {
                      $mtkKategori = 'Baik';
                      $mtkClass = 'bg-blue-100 text-blue-700';
                  } elseif ($mtkSkor >= 55) {
                      $mtkKategori = 'Cukup';
                      $mtkClass = 'bg-amber-100 text-amber-700';
                  } else {
                      $mtkKategori = 'Perlu Bimbingan';
                      $mtkClass = 'bg-rose-100 text-rose-700';
                  }
                @endphp
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xxs font-bold {{ $mtkClass }}">{{ $mtkKategori }}</span>
              @else
                <span class="text-slate-400 italic">-</span>
              @endif
            </td>
            <td class="py-3 px-4">
              @if($p->gaya_belajar_verified_at && $p->matematika_verified_at)
                <span class="text-emerald-700 font-bold">Selesai</span>
              @elseif($p->gaya_belajar_verified_at)
                <span class="text-blue-600 font-bold">Gaya Belajar</span>
              @else
                <span class="text-amber-600 font-bold">Belum</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="py-10 text-center text-slate-400">Tidak ada data ditemukan.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection

@push('styles')
<style>
  @media print {
    .no-print, #sidebar-petugas, header { display: none !important; }
    #main-content-petugas { margin-left: 0 !important; }
    main { padding: 0 !important; }
    .print-only { display: block !important; }
    .print-w-full { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
  }
</style>
@endpush


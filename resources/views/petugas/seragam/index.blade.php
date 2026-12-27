@extends('layouts.petugas')
@section('title', 'Loket Pemesanan Seragam')
@section('subtitle', 'Pendataan pemesanan seragam sekolah, atribut, dan cetak tanda bukti pemesanan')

@section('content')
<div class="space-y-6">

  {{-- Stats Row --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase block tracking-wider">Pendaftar Terverifikasi</span>
        <span class="text-2xl font-bold text-slate-800 block mt-1">{{ $totalAll }}</span>
        <span class="text-xxs text-slate-500 mt-0.5 block">
          <strong class="text-teal-600">{{ $totalSudah }}</strong> sudah pesan • <strong class="text-amber-600">{{ $totalBelum }}</strong> belum
        </span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
        <i class="fas fa-users"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase block tracking-wider">Total Tagihan Seragam</span>
        <span class="text-lg font-bold text-slate-800 block mt-1">Rp {{ number_format($totalNominal, 0, ',', '.') }}</span>
        <span class="text-xxs text-slate-400 mt-0.5 block">{{ $totalTransaksi }} transaksi pemesanan</span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
        <i class="fas fa-receipt"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase block tracking-wider">Total Terbayar</span>
        <span class="text-lg font-bold text-emerald-600 block mt-1">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</span>
        <span class="text-xxs text-slate-500 mt-0.5 block">
          <strong class="text-emerald-600">{{ $totalLunas }}</strong> Lunas • <strong class="text-blue-600">{{ $totalCicilan }}</strong> Cicilan
        </span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
        <i class="fas fa-check-double"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase block tracking-wider">Sisa Belum Terbayar</span>
        <span class="text-lg font-bold text-rose-600 block mt-1">Rp {{ number_format($totalSisaBayar, 0, ',', '.') }}</span>
        <span class="text-xxs text-slate-400 mt-0.5 block">{{ $totalBelumBayar }} pesanan belum bayar</span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg">
        <i class="fas fa-hourglass-half"></i>
      </div>
    </div>
  </div>

  {{-- Quick Actions --}}
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-2">
      <a href="{{ route('petugas.seragam.manual') }}"
         class="inline-flex items-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
        <i class="fas fa-plus-circle"></i> Pemesanan Manual (Non-PPDB / Umum)
      </a>
      <a href="{{ route('petugas.seragam.items') }}"
         class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold rounded-xl shadow-sm transition">
        <i class="fas fa-sliders-h text-teal-600"></i> Pengaturan Point Item &amp; Ukuran
      </a>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="{{ route('petugas.seragam.rekap-pembayaran') }}"
         class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
        <i class="fas fa-wallet"></i> Rekap Pembayaran
      </a>
      <a href="{{ route('petugas.seragam.laporan') }}"
         class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow-sm transition">
        <i class="fas fa-chart-bar"></i> Laporan Pemesanan
      </a>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    {{-- Filter & Search Bar --}}
    <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <h2 class="font-bold text-slate-800 text-sm flex items-center gap-2">
          <i class="fas fa-tshirt text-teal-500"></i> Data Pemesanan Seragam Siswa
        </h2>
      </div>
      <div class="flex gap-2 flex-wrap items-center">
        <select id="ajax-filter" class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-300 bg-white text-slate-600">
          <option value="">Semua Status</option>
          <option value="belum" {{ request('filter') === 'belum' ? 'selected' : '' }}>Belum Pesan</option>
          <option value="sudah" {{ request('filter') === 'sudah' ? 'selected' : '' }}>Sudah Pesan</option>
          <option value="lunas" {{ request('filter') === 'lunas' ? 'selected' : '' }}>Pembayaran Lunas</option>
          <option value="cicilan" {{ request('filter') === 'cicilan' ? 'selected' : '' }}>Pembayaran Cicilan</option>
          <option value="belum_bayar" {{ request('filter') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
        </select>
        <div class="relative">
          <input type="text" id="ajax-search" value="{{ request('search') }}" placeholder="Cari Nama / No Daftar..."
                 class="pl-8 pr-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300 w-52">
          <i class="fas fa-search absolute left-2.5 top-2.5 text-slate-400 text-xs"></i>
        </div>
        <select id="ajax-per-page" class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-300 bg-white text-slate-600">
          <option value="10"  {{ request('per_page', 20) == 10  ? 'selected' : '' }}>10 data</option>
          <option value="20"  {{ request('per_page', 20) == 20  ? 'selected' : '' }}>20 data</option>
          <option value="50"  {{ request('per_page', 20) == 50  ? 'selected' : '' }}>50 data</option>
          <option value="100" {{ request('per_page', 20) == 100 ? 'selected' : '' }}>100 data</option>
        </select>
        <button id="ajax-reset" class="px-4 py-2 bg-slate-100 text-slate-600 text-sm rounded-xl hover:bg-slate-200 transition font-medium hidden">
          Reset
        </button>
      </div>
    </div>

    @include('petugas.seragam.table')
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('ajax-search');
  const filterSelect = document.getElementById('ajax-filter');
  const perPageSelect = document.getElementById('ajax-per-page');
  const resetBtn = document.getElementById('ajax-reset');
  let debounceTimer;

  function fetchTable(url = null) {
    const params = new URLSearchParams();
    if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
    if (filterSelect.value) params.set('filter', filterSelect.value);
    if (perPageSelect.value) params.set('per_page', perPageSelect.value);

    resetBtn.classList.toggle('hidden', !searchInput.value.trim() && !filterSelect.value);

    const targetUrl = url || `{{ route('petugas.seragam.dashboard') }}?${params.toString()}`;
    fetch(targetUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(res => res.text())
      .then(html => {
        const container = document.getElementById('seragam-table-container');
        if (container) container.outerHTML = html;
      });
  }

  searchInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => fetchTable(), 350);
  });
  filterSelect.addEventListener('change', () => fetchTable());
  perPageSelect.addEventListener('change', () => fetchTable());
  resetBtn.addEventListener('click', () => {
    searchInput.value = '';
    filterSelect.value = '';
    fetchTable();
  });

  document.addEventListener('click', function(e) {
    const link = e.target.closest('#seragam-table-container .pagination-container a');
    if (link) {
      e.preventDefault();
      fetchTable(link.href);
    }
  });
});
</script>
@endsection


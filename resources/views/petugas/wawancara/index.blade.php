@extends('layouts.petugas')
@section('title', 'Wawancara & Gaya Belajar')
@section('subtitle', 'Uji keagamaan, kepribadian, gaya belajar (Visual, Auditori, Kinestetik), serta minat bakat calon siswa')

@section('content')
<div class="space-y-6">

  {{-- Stats Row --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase block tracking-wider">Total Pendaftar</span>
        <span class="text-2xl font-bold text-slate-800 block mt-1">{{ $totalAll }}</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
        <i class="fas fa-users"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase block tracking-wider">Belum Uji / Wawancara</span>
        <span class="text-2xl font-bold text-amber-600 block mt-1">{{ $totalBelum }}</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl animate-pulse">
        <i class="fas fa-comments animate-bounce"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase block tracking-wider">Sudah Uji / Wawancara</span>
        <span class="text-2xl font-bold text-emerald-600 block mt-1">{{ $totalSudah }}</span>
      </div>
      <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
        <i class="fas fa-check-circle"></i>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    {{-- Filter & Search Bar --}}
    <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-3 flex-wrap">
        <h2 class="font-bold text-slate-800 text-sm flex items-center gap-2">
          <i class="fas fa-comments text-purple-600"></i> Data Hasil Input Wawancara
        </h2>
        <button type="button" onclick="openTambahWawancaraModal()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
          <i class="fas fa-plus"></i> Tambah Data Wawancara
        </button>
      </div>
      <div class="flex gap-2 flex-wrap items-center">
        {{-- Filter Status Kelulusan --}}
        <select id="ajax-filter" class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 bg-white text-slate-600">
          <option value="">Semua Status</option>
          <option value="diterima" {{ request('filter') === 'diterima' ? 'selected' : '' }}>Diterima</option>
          <option value="ditolak" {{ request('filter') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
        {{-- Search --}}
        <div class="relative">
          <input type="text" id="ajax-search" value="{{ request('search') }}" placeholder="Cari Nama / No Daftar..."
                 class="pl-8 pr-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-300 w-52">
          <i class="fas fa-search absolute left-2.5 top-2.5 text-slate-400 text-xs"></i>
        </div>
        {{-- Per Page --}}
        <select id="ajax-per-page" class="text-sm border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 bg-white text-slate-600">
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

    {{-- Table Wrapper (AJAX target) --}}
    <div id="table-wrapper">
      @include('petugas.wawancara.table')
    </div>
  </div>

</div>

{{-- Modal Tambah Data Wawancara --}}
<div id="tambah-wawancara-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
  <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden border border-slate-100">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
      <div>
        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
          <i class="fas fa-comments text-purple-600"></i> Tambah Data Wawancara
        </h3>
        <p class="text-xs text-slate-500 mt-0.5">Pilih calon siswa yang akan diwawancarai</p>
      </div>
      <button type="button" onclick="closeTambahWawancaraModal()" class="w-8 h-8 rounded-lg hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <div class="p-4 border-b border-slate-100">
      <div class="relative">
        <input type="text" id="modal-search-calon" placeholder="Cari No Daftar, Nama Siswa, atau Asal Sekolah..."
               class="w-full pl-9 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-300">
        <i class="fas fa-search absolute left-3 top-3 text-slate-400 text-xs"></i>
      </div>
    </div>

    <div class="max-h-96 overflow-y-auto divide-y divide-slate-100" id="modal-calon-list">
      @forelse($calonBelumWawancara as $calon)
        <div class="modal-calon-item px-6 py-3.5 flex items-center justify-between gap-4 hover:bg-slate-50 transition"
             data-search="{{ strtolower($calon->no_daftar . ' ' . $calon->nama_lengkap . ' ' . ($calon->asal_sekolah ?? '')) }}">
          <div class="min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <span class="font-mono font-bold text-xs text-blue-600">{{ $calon->no_daftar }}</span>
              @if($calon->kesehatan_verified_at)
                <span class="px-2 py-0.5 rounded-full text-xxs font-bold bg-emerald-100 text-emerald-700">Siap Wawancara</span>
              @else
                <span class="px-2 py-0.5 rounded-full text-xxs font-bold bg-amber-100 text-amber-700">Belum Cek Kesehatan</span>
              @endif
            </div>
            <p class="font-bold text-sm text-slate-800 truncate mt-0.5">{{ $calon->nama_lengkap }}</p>
            <p class="text-xs text-slate-400 truncate">{{ $calon->asal_sekolah ?? '-' }}</p>
          </div>
          @if($calon->kesehatan_verified_at)
            <a href="{{ route('petugas.wawancara.show', $calon->id) }}"
               class="flex-shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-xl transition">
              <i class="fas fa-arrow-right"></i> Input Wawancara
            </a>
          @else
            <button type="button" disabled title="Selesaikan tes kesehatan terlebih dahulu"
                    class="flex-shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 text-slate-400 text-xs font-bold rounded-xl cursor-not-allowed">
              <i class="fas fa-lock"></i> Input Wawancara
            </button>
          @endif
        </div>
      @empty
        <div class="py-12 text-center text-slate-400">
          <i class="fas fa-check-circle text-3xl text-emerald-400 mb-2 block"></i>
          <p class="text-sm font-semibold text-slate-600">Semua pendaftar terverifikasi sudah selesai wawancara.</p>
        </div>
      @endforelse
      <div id="modal-calon-empty" class="hidden py-10 text-center text-slate-400">
        <i class="fas fa-search text-2xl mb-2 block"></i>
        <p class="text-xs">Calon siswa tidak ditemukan.</p>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const searchInput  = document.getElementById('ajax-search');
    const filterSelect = document.getElementById('ajax-filter');
    const perPageSelect = document.getElementById('ajax-per-page');
    const resetBtn     = document.getElementById('ajax-reset');
    const tableWrapper = document.getElementById('table-wrapper');

    let debounceTimer;

    function checkResetBtn() {
      if (searchInput.value || filterSelect.value || perPageSelect.value != 20) {
        resetBtn.classList.remove('hidden');
      } else {
        resetBtn.classList.add('hidden');
      }
    }

    function fetchTable(url = "{{ route('petugas.wawancara.dashboard') }}") {
      const search  = searchInput.value;
      const filter  = filterSelect.value;
      const perPage = perPageSelect.value;

      const requestUrl = new URL(url);
      if (search)  requestUrl.searchParams.set('search', search);
      if (filter)  requestUrl.searchParams.set('filter', filter);
      if (perPage) requestUrl.searchParams.set('per_page', perPage);

      tableWrapper.style.opacity = '0.5';

      fetch(requestUrl, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(r => r.text())
      .then(html => {
        tableWrapper.innerHTML = html;
        tableWrapper.style.opacity = '1';
        checkResetBtn();
        bindPagination();
      })
      .catch(() => { tableWrapper.style.opacity = '1'; });
    }

    function bindPagination() {
      const links = tableWrapper.querySelectorAll('.pagination-container a, .pagination a');
      links.forEach(link => {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          fetchTable(this.href);
        });
      });
    }

    // Events
    searchInput.addEventListener('input', function () {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => fetchTable(), 300);
    });
    filterSelect.addEventListener('change',  () => fetchTable());
    perPageSelect.addEventListener('change', () => fetchTable());
    resetBtn.addEventListener('click', function () {
      searchInput.value    = '';
      filterSelect.value   = '';
      perPageSelect.value  = '20';
      fetchTable();
    });

    // Init
    bindPagination();
    checkResetBtn();

    // Modal search filter
    const modalSearch = document.getElementById('modal-search-calon');
    if (modalSearch) {
      modalSearch.addEventListener('input', function () {
        const keyword = this.value.trim().toLowerCase();
        const items = document.querySelectorAll('#modal-calon-list .modal-calon-item');
        let visibleCount = 0;

        items.forEach(item => {
          const text = item.getAttribute('data-search') || '';
          const match = text.includes(keyword);
          item.classList.toggle('hidden', !match);
          if (match) visibleCount++;
        });

        const emptyEl = document.getElementById('modal-calon-empty');
        if (emptyEl) {
          emptyEl.classList.toggle('hidden', visibleCount > 0 || items.length === 0);
        }
      });
    }

    const modalEl = document.getElementById('tambah-wawancara-modal');
    if (modalEl) {
      modalEl.addEventListener('click', function (e) {
        if (e.target === modalEl) {
          closeTambahWawancaraModal();
        }
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeTambahWawancaraModal();
      }
    });
  });

  function openTambahWawancaraModal() {
    const modal = document.getElementById('tambah-wawancara-modal');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    const search = document.getElementById('modal-search-calon');
    if (search) setTimeout(() => search.focus(), 50);
  }

  function closeTambahWawancaraModal() {
    const modal = document.getElementById('tambah-wawancara-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
@endpush

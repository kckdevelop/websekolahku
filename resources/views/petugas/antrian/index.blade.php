@extends('layouts.petugas')
@section('title', 'Pemanggilan Antrian')
@section('subtitle', 'Pemanggilan dan proses nomor antrian loket pendaftaran')

@section('content')
@if($lokets->isEmpty())
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-10 text-center">
    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <i class="fas fa-exclamation-triangle text-2xl"></i>
    </div>
    @if($hasAnyActiveLoket ?? false)
      <h3 class="text-lg font-bold text-slate-800 mb-2">Belum Ada Loket Ditugaskan</h3>
      <p class="text-sm text-slate-500 max-w-md mx-auto">
        Anda belum ditugaskan ke loket antrian manapun. Silakan hubungi Administrator untuk mengatur ketugasan loket Anda pada halaman Kelola Antrian Admin.
      </p>
    @else
      <h3 class="text-lg font-bold text-slate-800 mb-2">Belum Ada Loket Aktif</h3>
      <p class="text-sm text-slate-500 max-w-md mx-auto">
        Unit layanan dan loket antrian belum dikonfigurasi. Silakan hubungi Administrator untuk menambahkan Unit &amp; Loket pada halaman Admin Utama.
      </p>
    @endif
  </div>
@else
  {{-- Pilih / Info Loket --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
        <i class="fas fa-desktop"></i>
      </div>
      <div>
        <div class="flex items-center gap-2 flex-wrap">
          <h2 class="text-sm font-bold text-slate-800">{{ $loket->nama_loket }}</h2>
          @if($loket->user)
            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[11px] font-semibold">
              <i class="fas fa-user-check mr-1"></i>{{ $loket->user->name }}
            </span>
          @endif
        </div>
        <p class="text-xs text-slate-500">Unit: <span class="font-semibold text-blue-600">{{ $loket->unit->unit }} ({{ $loket->unit->kode_unit }})</span></p>
      </div>
    </div>

    @if($lokets->count() > 1)
      <div class="flex items-center gap-2 flex-wrap">
        @foreach($lokets as $itemLoket)
          <a href="{{ route('petugas.antrian.index', ['loket_id' => $itemLoket->id]) }}"
             class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ $loket->id === $itemLoket->id ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            {{ $itemLoket->nama_loket }} ({{ $itemLoket->unit->kode_unit }})
          </a>
        @endforeach
      </div>
    @else
      <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-700 rounded-xl text-xs font-semibold">
        <i class="fas fa-lock text-[10px]"></i> Sesi Loket Terkunci
      </span>
    @endif
  </div>

  {{-- Info Antrian Menunggu --}}
  <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-2xl shadow-md p-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 bg-white/15 rounded-xl flex items-center justify-center flex-shrink-0">
        <i class="fas fa-users text-xl"></i>
      </div>
      <div>
        <p class="text-xs text-blue-100 uppercase tracking-wider font-semibold">Antrian Menunggu Hari Ini</p>
        <p class="text-2xl font-extrabold"><span id="waiting-count">{{ $antrianMenunggu->count() }}</span> <span class="text-sm font-normal text-blue-100">orang</span></p>
      </div>
    </div>
    <div id="waiting-next-list" class="flex items-center gap-2 flex-wrap">
      @if($antrianMenunggu->isNotEmpty())
        <span class="text-xs text-blue-100">Berikutnya:</span>
        @foreach($antrianMenunggu->take(5) as $waiting)
          <span class="px-2.5 py-1 bg-white/20 rounded-lg text-xs font-bold">{{ $waiting->nomor_antrian }}</span>
        @endforeach
        @if($antrianMenunggu->count() > 5)
          <span class="text-xs text-blue-100">+{{ $antrianMenunggu->count() - 5 }} lagi</span>
        @endif
      @else
        <span class="text-xs bg-white/15 px-3 py-1.5 rounded-xl">Belum ada antrian menunggu</span>
      @endif
    </div>
  </div>

  {{-- Card Utama: Dipanggil & Diproses --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Antrian Dipanggil --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 text-center">
      <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-4">Antrian Dipanggil</h3>
      @if($antrianSekarang)
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-2xl p-6">
          <p class="text-5xl font-extrabold text-slate-900 tracking-tight">{{ $antrianSekarang->nomor_antrian }}</p>
          <p class="text-sm font-semibold text-blue-700 mt-2">{{ $antrianSekarang->unit->unit }}</p>
          <p class="text-xs text-slate-500 mt-1">
            <i class="far fa-clock mr-1"></i> Dipanggil: {{ $antrianSekarang->dipanggil_at?->format('H:i:s') ?? '-' }}
          </p>
        </div>
      @else
        <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-8 text-slate-400">
          <i class="fas fa-bullhorn text-3xl mb-2 opacity-50"></i>
          <p class="text-sm">Belum ada antrian yang dipanggil</p>
        </div>
      @endif
    </div>

    {{-- Sedang / Terakhir Diproses --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 text-center">
      <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-4">Sedang / Terakhir Diproses</h3>
      @if($antrianProses)
        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-200 rounded-2xl p-6">
          <p class="text-5xl font-extrabold text-slate-900 tracking-tight">{{ $antrianProses->nomor_antrian }}</p>
          <p class="text-sm font-semibold text-emerald-700 mt-2">{{ $antrianProses->unit->unit }}</p>
          <p class="text-xs text-slate-500 mt-1">
            <i class="fas fa-check-circle text-emerald-500 mr-1"></i> Diproses: {{ $antrianProses->diproses_at?->format('H:i:s') ?? '-' }}
          </p>
        </div>
      @else
        <div class="bg-slate-50 border border-dashed border-slate-200 rounded-2xl p-8 text-slate-400">
          <i class="fas fa-tasks text-3xl mb-2 opacity-50"></i>
          <p class="text-sm">Belum ada antrian yang diproses hari ini</p>
        </div>
      @endif
    </div>
  </div>

  {{-- Tombol Aksi Pemanggilan & Proses --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 mb-6">
    <div class="flex flex-wrap justify-center gap-3">
      {{-- Panggil --}}
      <form action="{{ route('petugas.antrian.panggil', $loket->id) }}" method="POST">
        @csrf
        <button type="submit" id="btn-panggil"
          {{ ($antrianSekarang || $antrianMenunggu->isEmpty()) ? 'disabled' : '' }}
          class="flex items-center gap-2.5 px-7 py-3.5 rounded-xl font-bold text-sm transition shadow-sm {{ ($antrianSekarang || $antrianMenunggu->isEmpty()) ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 text-white hover:scale-[1.02]' }}">
          <i class="fas fa-bullhorn"></i>
          <span>Panggil Berikutnya</span>
        </button>
      </form>

      {{-- Ulang --}}
      <form action="{{ route('petugas.antrian.ulang', $loket->id) }}" method="POST">
        @csrf
        <button type="submit"
          {{ !$antrianSekarang ? 'disabled' : '' }}
          class="flex items-center gap-2.5 px-7 py-3.5 rounded-xl font-bold text-sm transition shadow-sm {{ !$antrianSekarang ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-amber-500 hover:bg-amber-600 text-white hover:scale-[1.02]' }}">
          <i class="fas fa-redo"></i>
          <span>Ulang Panggilan</span>
        </button>
      </form>

      {{-- Proses --}}
      <form action="{{ route('petugas.antrian.proses', $loket->id) }}" method="POST">
        @csrf
        <button type="submit"
          {{ !$antrianSekarang ? 'disabled' : '' }}
          class="flex items-center gap-2.5 px-7 py-3.5 rounded-xl font-bold text-sm transition shadow-sm {{ !$antrianSekarang ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700 text-white hover:scale-[1.02]' }}">
          <i class="fas fa-check-circle"></i>
          <span>Proses</span>
        </button>
      </form>

      {{-- Lewati --}}
      <form action="{{ route('petugas.antrian.lewati', $loket->id) }}" method="POST">
        @csrf
        <button type="submit"
          {{ !$antrianSekarang ? 'disabled' : '' }}
          class="flex items-center gap-2.5 px-7 py-3.5 rounded-xl font-bold text-sm transition shadow-sm {{ !$antrianSekarang ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-rose-600 hover:bg-rose-700 text-white hover:scale-[1.02]' }}">
          <i class="fas fa-forward"></i>
          <span>Lewati</span>
        </button>
      </form>
    </div>
  </div>

  {{-- Daftar Antrian Dilewati --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 bg-slate-800 text-white flex items-center justify-between">
      <h3 class="text-sm font-bold flex items-center gap-2">
        <i class="fas fa-list-ol text-amber-400"></i> Antrian Dilewati Hari Ini
      </h3>
      <span class="text-xs bg-slate-700 px-2.5 py-1 rounded-full">{{ $antrianDilewati->count() }} antrian</span>
    </div>
    <div class="divide-y divide-slate-100">
      @forelse($antrianDilewati as $item)
        <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50 transition">
          <div>
            <p class="font-bold text-slate-800 text-base">{{ $item->nomor_antrian }}</p>
            <p class="text-xs text-slate-500">Unit: {{ $item->unit->unit }}</p>
          </div>
          <div class="flex items-center gap-3">
            <span class="text-xs font-semibold text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-full">
              Dilewati
            </span>
            <form action="{{ route('petugas.antrian.panggil-ulang', $loket->id) }}" method="POST">
              @csrf
              <input type="hidden" name="id" value="{{ $item->id }}">
              <button type="submit"
                {{ $antrianSekarang ? 'disabled' : '' }}
                class="text-xs px-3.5 py-1.5 rounded-lg font-semibold transition {{ $antrianSekarang ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 text-white' }}">
                <i class="fas fa-redo mr-1"></i> Panggil Ulang
              </button>
            </form>
          </div>
        </div>
      @empty
        <div class="p-8 text-center text-slate-400">
          <i class="fas fa-inbox text-3xl mb-2 opacity-50"></i>
          <p class="text-sm">Belum ada antrian yang dilewati hari ini</p>
        </div>
      @endforelse
    </div>
  </div>
@endif

@if($loket)
<script>
  (function() {
    const statsUrl = "{{ route('petugas.antrian.waiting-stats', $loket->id) }}";
    const countEl = document.getElementById('waiting-count');
    const nextListEl = document.getElementById('waiting-next-list');
    const btnPanggil = document.getElementById('btn-panggil');

    async function refreshWaitingStats() {
      try {
        const res = await fetch(statsUrl, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) return;
        const data = await res.json();

        if (countEl) {
          countEl.textContent = data.count;
        }

        if (nextListEl) {
          if (data.count > 0 && Array.isArray(data.next) && data.next.length > 0) {
            let html = '<span class="text-xs text-blue-100">Berikutnya:</span>';
            data.next.forEach(num => {
              const span = document.createElement('span');
              span.className = 'px-2.5 py-1 bg-white/20 rounded-lg text-xs font-bold';
              span.textContent = num;
              html += span.outerHTML;
            });
            if (data.count > 5) {
              html += `<span class="text-xs text-blue-100">+${data.count - 5} lagi</span>`;
            }
            nextListEl.innerHTML = html;
          } else {
            nextListEl.innerHTML = '<span class="text-xs bg-white/15 px-3 py-1.5 rounded-xl">Belum ada antrian menunggu</span>';
          }
        }

        if (btnPanggil) {
          const canCall = !data.has_called && data.count > 0;
          btnPanggil.disabled = !canCall;
          btnPanggil.className = 'flex items-center gap-2.5 px-7 py-3.5 rounded-xl font-bold text-sm transition shadow-sm ' +
            (canCall
              ? 'bg-blue-600 hover:bg-blue-700 text-white hover:scale-[1.02]'
              : 'bg-slate-200 text-slate-400 cursor-not-allowed');
        }
      } catch (err) {
        console.error('Gagal memperbarui antrian menunggu:', err);
      }
    }

    setInterval(refreshWaitingStats, 3000);
  })();
</script>
@endif
@endsection


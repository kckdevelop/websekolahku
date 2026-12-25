@if($loket)
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-5">
  <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
    {{-- Kiri: Info Loket + Status Antrian --}}
    <div class="flex flex-wrap items-center gap-3">
      <div class="flex items-center gap-2.5 bg-blue-50 border border-blue-100 rounded-xl px-3.5 py-2">
        <i class="fas fa-bullhorn text-blue-600"></i>
        <div>
          <p class="text-[11px] font-semibold text-blue-600 uppercase leading-none">Pemanggilan Antrian</p>
          @if($lokets->count() > 1)
            <select onchange="window.location.href='{{ route('petugas.pendaftar') }}?loket_id=' + this.value"
              class="mt-0.5 text-xs font-bold text-slate-800 bg-transparent border-0 p-0 focus:ring-0 cursor-pointer">
              @foreach($lokets as $itemLoket)
                <option value="{{ $itemLoket->id }}" {{ $loket->id === $itemLoket->id ? 'selected' : '' }}>
                  {{ $itemLoket->nama_loket }} ({{ $itemLoket->unit->kode_unit }})
                </option>
              @endforeach
            </select>
          @else
            <p class="text-xs font-bold text-slate-800 mt-0.5">{{ $loket->nama_loket }} ({{ $loket->unit->unit }})</p>
          @endif
        </div>
      </div>

      {{-- Sedang Dipanggil --}}
      <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2">
        <span class="text-xs text-slate-500">Dipanggil:</span>
        <span id="widget-called-number" class="text-base font-extrabold text-slate-900">
          {{ $antrianSekarang ? $antrianSekarang->nomor_antrian : '-' }}
        </span>
      </div>

      {{-- Realtime Menunggu --}}
      <div class="flex items-center gap-2 bg-indigo-50 border border-indigo-100 rounded-xl px-3.5 py-2">
        <span class="text-xs text-indigo-700 font-medium">Menunggu:</span>
        <span id="widget-waiting-count" class="text-sm font-extrabold text-indigo-800">{{ $antrianMenunggu->count() }}</span>
        <span id="widget-waiting-next" class="text-xs font-bold text-indigo-600">
          @if($antrianMenunggu->isNotEmpty())
            ({{ $antrianMenunggu->first()->nomor_antrian }})
          @endif
        </span>
      </div>
    </div>

    {{-- Kanan: Tombol Aksi Simpel --}}
    <div class="flex flex-wrap items-center gap-2">
      <form action="{{ route('petugas.antrian.panggil', $loket->id) }}" method="POST">
        @csrf
        <button type="submit" id="widget-btn-panggil"
          {{ ($antrianSekarang || $antrianMenunggu->isEmpty()) ? 'disabled' : '' }}
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition {{ ($antrianSekarang || $antrianMenunggu->isEmpty()) ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 text-white shadow-sm' }}">
          <i class="fas fa-bullhorn"></i> Panggil
        </button>
      </form>

      <form action="{{ route('petugas.antrian.ulang', $loket->id) }}" method="POST">
        @csrf
        <button type="submit"
          {{ !$antrianSekarang ? 'disabled' : '' }}
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition {{ !$antrianSekarang ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-amber-500 hover:bg-amber-600 text-white shadow-sm' }}">
          <i class="fas fa-redo"></i> Ulang
        </button>
      </form>

      <form action="{{ route('petugas.antrian.proses', $loket->id) }}" method="POST">
        @csrf
        <button type="submit"
          {{ !$antrianSekarang ? 'disabled' : '' }}
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition {{ !$antrianSekarang ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm' }}">
          <i class="fas fa-check-circle"></i> Proses
        </button>
      </form>

      <form action="{{ route('petugas.antrian.lewati', $loket->id) }}" method="POST">
        @csrf
        <button type="submit"
          {{ !$antrianSekarang ? 'disabled' : '' }}
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition {{ !$antrianSekarang ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-rose-600 hover:bg-rose-700 text-white shadow-sm' }}">
          <i class="fas fa-forward"></i> Lewati
        </button>
      </form>

      <a href="{{ route('petugas.antrian.index', ['loket_id' => $loket->id]) }}"
        class="inline-flex items-center gap-1 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition"
        title="Buka halaman penuh antrian & daftar dilewati">
        <i class="fas fa-external-link-alt"></i>
      </a>
    </div>
  </div>
</div>

<script>
  (function() {
    const statsUrl = "{{ route('petugas.antrian.waiting-stats', $loket->id) }}";
    const countEl = document.getElementById('widget-waiting-count');
    const nextEl = document.getElementById('widget-waiting-next');
    const calledEl = document.getElementById('widget-called-number');
    const btnPanggil = document.getElementById('widget-btn-panggil');

    async function refreshWidgetWaiting() {
      try {
        const res = await fetch(statsUrl, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) return;
        const data = await res.json();

        if (countEl) countEl.textContent = data.count;
        if (calledEl) calledEl.textContent = data.called_number || '-';
        if (nextEl) {
          nextEl.textContent = (data.count > 0 && Array.isArray(data.next) && data.next.length > 0)
            ? `(${data.next[0]})`
            : '';
        }
        if (btnPanggil) {
          const canCall = !data.has_called && data.count > 0;
          btnPanggil.disabled = !canCall;
          btnPanggil.className = 'inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition ' +
            (canCall
              ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-sm'
              : 'bg-slate-200 text-slate-400 cursor-not-allowed');
        }
      } catch (e) {
        console.error('Gagal memperbarui widget antrian:', e);
      }
    }

    setInterval(refreshWidgetWaiting, 3000);
  })();
</script>
@elseif(($hasAnyActiveLoket ?? false) && auth()->user()?->role === 'petugas')
<div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-4 mb-5 flex items-center gap-3 text-xs">
  <i class="fas fa-user-clock text-amber-600 text-base"></i>
  <span>Anda belum ditugaskan ke loket antrian manapun. Hubungi Administrator untuk mengatur ketugasan loket Anda.</span>
</div>
@endif


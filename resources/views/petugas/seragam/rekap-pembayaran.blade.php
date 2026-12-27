@extends('layouts.petugas')
@section('title', 'Rekap Pembayaran Pemesanan Seragam')
@section('subtitle', 'Rekapitulasi tagihan, pembayaran masuk (tunai/transfer), cicilan, dan pelunasan seragam')

@section('content')
<div class="space-y-6">

  @if(session('success'))
    <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2 no-print">
      <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
  @endif

  {{-- Stats Cards --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 no-print">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Total Tagihan</span>
        <span class="text-lg font-bold text-slate-800 mt-1 block">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</span>
        <span class="text-xxs text-slate-400 block">{{ $totalPesanan }} pesanan seragam</span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-lg">
        <i class="fas fa-file-invoice-dollar"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Total Terbayar</span>
        <span class="text-lg font-bold text-emerald-600 mt-1 block">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</span>
        <span class="text-xxs text-slate-500 block">
          Tunai: Rp {{ number_format($totalTunai, 0, ',', '.') }} • Transfer: Rp {{ number_format($totalTransfer, 0, ',', '.') }}
        </span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
        <i class="fas fa-money-bill-wave"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Sisa Belum Terbayar</span>
        <span class="text-lg font-bold text-rose-600 mt-1 block">Rp {{ number_format($totalSisa, 0, ',', '.') }}</span>
        <span class="text-xxs text-slate-400 block">{{ $countBelumBayar }} belum bayar • {{ $countCicilan }} cicilan</span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg">
        <i class="fas fa-hourglass-half"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Status Pelunasan</span>
        <span class="text-2xl font-bold text-teal-600 mt-1 block">{{ $countLunas }} <span class="text-xs font-semibold text-slate-400">/ {{ $totalPesanan }} Lunas</span></span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
        <i class="fas fa-check-circle"></i>
      </div>
    </div>
  </div>

  {{-- Filter & Actions --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4 no-print">
    <form method="GET" action="{{ route('petugas.seragam.rekap-pembayaran') }}" class="flex flex-wrap items-center gap-3">
      <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-500 font-semibold">Dari:</span>
        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
               class="border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-700">
      </div>
      <div class="flex items-center gap-1.5 text-xs">
        <span class="text-slate-500 font-semibold">Sampai:</span>
        <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
               class="border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-700">
      </div>
      <select name="status_pembayaran" class="text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-600">
        <option value="">-- Semua Status Bayar --</option>
        <option value="lunas" {{ request('status_pembayaran') === 'lunas' ? 'selected' : '' }}>Lunas</option>
        <option value="cicilan" {{ request('status_pembayaran') === 'cicilan' ? 'selected' : '' }}>Cicilan</option>
        <option value="belum_bayar" {{ request('status_pembayaran') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
      </select>
      <select name="metode" class="text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-600">
        <option value="">-- Semua Metode --</option>
        <option value="tunai" {{ request('metode') === 'tunai' ? 'selected' : '' }}>Tunai</option>
        <option value="transfer" {{ request('metode') === 'transfer' ? 'selected' : '' }}>Transfer</option>
      </select>
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama / no daftar..."
             class="px-3 py-2 text-xs border border-slate-200 rounded-xl w-52 bg-white text-slate-700">
      <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">Filter</button>
      @if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'status_pembayaran', 'metode', 'search']))
        <a href="{{ route('petugas.seragam.rekap-pembayaran') }}" class="text-xs text-slate-500 hover:text-slate-700 font-semibold">Reset</a>
      @endif
    </form>

    <div class="flex flex-wrap gap-2">
      <button type="button" onclick="window.print()"
              class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">
        <i class="fas fa-print"></i> Cetak Rekap Pembayaran
      </button>
    </div>
  </div>

  {{-- Print Header --}}
  <div class="hidden print-only mb-4 border-b-2 border-slate-800 pb-3">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-base font-bold text-slate-900 uppercase">{{ $schoolSetting->nama_sekolah ?? 'SMK Muhammadiyah 1 Bantul' }}</h2>
        <p class="text-sm font-bold text-slate-700 mt-0.5">Rekapitulasi Pembayaran Pemesanan Seragam</p>
      </div>
      <div class="text-right text-xs text-slate-600">
        <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
        @if(request('tanggal_mulai') || request('tanggal_selesai'))
          <p>Periode: {{ request('tanggal_mulai') ?: '...' }} s/d {{ request('tanggal_selesai') ?: '...' }}</p>
        @endif
      </div>
    </div>
  </div>

  {{-- Tabel Rekap Pembayaran per Pesanan --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
      <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
        <i class="fas fa-wallet text-emerald-600"></i> Rekap Pembayaran per Pemesanan
      </h3>
      <span class="text-xs text-slate-500 font-semibold">{{ $totalPesanan }} pesanan</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xxs font-bold">
            <th class="py-3 px-4">Kode</th>
            <th class="py-3 px-4">Tanggal</th>
            <th class="py-3 px-4">Pemesan</th>
            <th class="py-3 px-4 text-right">Total Tagihan</th>
            <th class="py-3 px-4 text-right">Terbayar</th>
            <th class="py-3 px-4 text-right">Sisa</th>
            <th class="py-3 px-4 text-center">Status Bayar</th>
            <th class="py-3 px-4 text-center no-print">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($pesanans as $order)
          <tr class="hover:bg-slate-50/50 transition">
            <td class="py-3 px-4 font-mono font-bold text-teal-700">{{ $order->kode_pemesanan }}</td>
            <td class="py-3 px-4 text-slate-600">{{ $order->tanggal_pesan->format('d/m/Y') }}</td>
            <td class="py-3 px-4">
              <span class="font-bold text-slate-800 block">{{ $order->nama_pemesan }}</span>
              <span class="text-xxs text-slate-400">{{ $order->no_daftar ?? 'Manual' }} {{ $order->jurusan ? '• ' . $order->jurusan : '' }}</span>
            </td>
            <td class="py-3 px-4 text-right font-bold text-slate-800">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-right font-bold text-emerald-600">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-right font-bold {{ $order->sisa_bayar > 0 ? 'text-rose-600' : 'text-slate-400' }}">
              Rp {{ number_format($order->sisa_bayar, 0, ',', '.') }}
            </td>
            <td class="py-3 px-4 text-center">
              <span class="px-2.5 py-0.5 rounded-full text-xxs font-bold uppercase
                {{ $order->status_pembayaran === 'lunas' ? 'bg-emerald-100 text-emerald-700' : ($order->status_pembayaran === 'cicilan' ? 'bg-blue-100 text-blue-700' : 'bg-rose-100 text-rose-700') }}">
                {{ $order->status_pembayaran === 'lunas' ? 'Lunas' : ($order->status_pembayaran === 'cicilan' ? 'Cicilan' : 'Belum Bayar') }}
              </span>
            </td>
            <td class="py-3 px-4 text-center no-print">
              <div class="inline-flex items-center gap-1">
                @if($order->sisa_bayar > 0)
                  <button type="button"
                          onclick="openBayarModal({{ $order->id }}, '{{ $order->kode_pemesanan }}', '{{ addslashes($order->nama_pemesan) }}', {{ $order->sisa_bayar }})"
                          class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold transition">
                    <i class="fas fa-plus-circle"></i> Bayar
                  </button>
                @endif
                @if($order->pendaftaran_id)
                  <a href="{{ route('petugas.seragam.show', $order->pendaftaran_id) }}"
                     class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg font-bold transition">
                    <i class="fas fa-eye"></i> Detail
                  </a>
                @endif
                <a href="{{ route('petugas.seragam.bukti', $order->id) }}" target="_blank"
                   class="inline-flex items-center gap-1 px-2.5 py-1 bg-teal-50 hover:bg-teal-100 text-teal-700 rounded-lg font-bold transition">
                  <i class="fas fa-print"></i> Bukti
                </a>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="py-8 text-center text-slate-400">Belum ada data pemesanan seragam.</td>
          </tr>
          @endforelse
        </tbody>
        @if($pesanans->isNotEmpty())
        <tfoot>
          <tr class="bg-slate-50 border-t-2 border-slate-200 font-bold text-slate-800">
            <td colspan="3" class="py-3 px-4 text-right">TOTAL ({{ $totalPesanan }} PESANAN)</td>
            <td class="py-3 px-4 text-right">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-right text-emerald-700">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-right text-rose-600">Rp {{ number_format($totalSisa, 0, ',', '.') }}</td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
        @endif
      </table>
    </div>
  </div>

  {{-- Tabel Riwayat Transaksi Pembayaran Masuk --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
      <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
        <i class="fas fa-history text-teal-600"></i> Riwayat Transaksi Pembayaran Masuk
      </h3>
      <span class="text-xs text-slate-500 font-semibold">{{ $riwayatPembayarans->count() }} transaksi</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xxs font-bold">
            <th class="py-3 px-4">Tanggal Bayar</th>
            <th class="py-3 px-4">Kode Pemesanan</th>
            <th class="py-3 px-4">Pemesan</th>
            <th class="py-3 px-4 text-center">Metode</th>
            <th class="py-3 px-4">Keterangan</th>
            <th class="py-3 px-4">Petugas</th>
            <th class="py-3 px-4 text-right">Nominal</th>
            <th class="py-3 px-4 text-center no-print w-16">Hapus</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($riwayatPembayarans as $bayar)
          <tr class="hover:bg-slate-50/50 transition">
            <td class="py-3 px-4 text-slate-700">{{ $bayar->tanggal_bayar->format('d/m/Y') }}</td>
            <td class="py-3 px-4 font-mono font-bold text-teal-700">{{ $bayar->pemesananSeragam->kode_pemesanan ?? '-' }}</td>
            <td class="py-3 px-4 font-semibold text-slate-800">{{ $bayar->pemesananSeragam->nama_pemesan ?? '-' }}</td>
            <td class="py-3 px-4 text-center">
              <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xxs font-bold uppercase">{{ $bayar->metode }}</span>
            </td>
            <td class="py-3 px-4 text-slate-500">{{ $bayar->keterangan ?? '-' }}</td>
            <td class="py-3 px-4 text-slate-500">{{ $bayar->petugas }}</td>
            <td class="py-3 px-4 text-right font-bold text-emerald-700">Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-center no-print">
              <form method="POST" action="{{ route('petugas.seragam.pembayaran.destroy', $bayar->id) }}"
                    onsubmit="return confirm('Hapus riwayat pembayaran Rp {{ number_format($bayar->nominal, 0, ',', '.') }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-rose-500 hover:text-rose-700 p-1">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="py-8 text-center text-slate-400">Belum ada transaksi pembayaran masuk.</td>
          </tr>
          @endforelse
        </tbody>
        @if($riwayatPembayarans->isNotEmpty())
        <tfoot>
          <tr class="bg-slate-50 border-t-2 border-slate-200 font-bold text-slate-800">
            <td colspan="6" class="py-3 px-4 text-right">TOTAL PEMBAYARAN MASUK</td>
            <td class="py-3 px-4 text-right text-emerald-700">Rp {{ number_format($riwayatPembayarans->sum('nominal'), 0, ',', '.') }}</td>
            <td class="no-print"></td>
          </tr>
        </tfoot>
        @endif
      </table>
    </div>
  </div>

</div>

{{-- Modal Input Pembayaran --}}
<div id="modal-bayar" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4 no-print">
  <div class="bg-white rounded-2xl shadow-xl border border-slate-100 w-full max-w-md overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
      <div>
        <h3 class="text-sm font-bold text-slate-800">Catat Pembayaran Seragam</h3>
        <p id="modal-bayar-subtitle" class="text-xxs text-slate-500 mt-0.5"></p>
      </div>
      <button type="button" onclick="closeBayarModal()" class="text-slate-400 hover:text-slate-600 p-1">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="modal-bayar-form" method="POST" action="" class="p-5 space-y-4 text-xs">
      @csrf
      <div>
        <label class="block font-semibold text-slate-600 mb-1">Tanggal Bayar <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" required
               class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-300">
      </div>
      <div>
        <div class="flex items-center justify-between mb-1">
          <label class="font-semibold text-slate-600">Nominal Pembayaran <span class="text-red-500">*</span></label>
          <span id="modal-bayar-sisa" class="text-xxs font-bold text-rose-600"></span>
        </div>
        <input type="number" name="nominal" id="modal-bayar-nominal" min="1" required
               class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-300 font-bold text-emerald-700">
      </div>
      <div>
        <label class="block font-semibold text-slate-600 mb-1">Metode Pembayaran <span class="text-red-500">*</span></label>
        <select name="metode" required class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-300 bg-white">
          <option value="tunai">Tunai</option>
          <option value="transfer">Transfer</option>
        </select>
      </div>
      <div>
        <label class="block font-semibold text-slate-600 mb-1">Keterangan (opsional)</label>
        <input type="text" name="keterangan" placeholder="DP / Pelunasan / Angsuran..."
               class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-300">
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeBayarModal()"
                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition">
          Batal
        </button>
        <button type="submit"
                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition">
          <i class="fas fa-save mr-1"></i> Simpan Pembayaran
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openBayarModal(pesananId, kode, nama, sisa) {
  const modal = document.getElementById('modal-bayar');
  const form = document.getElementById('modal-bayar-form');
  form.action = `{{ url('petugas/seragam/pesanan') }}/${pesananId}/pembayaran`;
  document.getElementById('modal-bayar-subtitle').textContent = `${kode} • ${nama}`;
  document.getElementById('modal-bayar-sisa').textContent = `Sisa: Rp ${Number(sisa).toLocaleString('id-ID')}`;
  document.getElementById('modal-bayar-nominal').value = sisa;
  modal.classList.remove('hidden');
  modal.classList.add('flex');
}

function closeBayarModal() {
  const modal = document.getElementById('modal-bayar');
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}
</script>

<style>
@media print {
  .no-print { display: none !important; }
  .print-only { display: block !important; }
  aside, header { display: none !important; }
  #main-content-petugas { margin-left: 0 !important; }
}
</style>
@endsection


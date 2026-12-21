@extends('layouts.petugas')
@section('title', 'Laporan Pemesanan Seragam')
@section('subtitle', 'Rekapitulasi transaksi pemesanan seragam dan kebutuhan item per ukuran')

@section('content')
<div class="space-y-6">

  {{-- Stats Cards --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 no-print">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Total Transaksi</span>
        <span class="text-2xl font-bold text-slate-800 mt-1 block">{{ $totalTransaksi }}</span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
        <i class="fas fa-file-invoice"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Total Item Terpesan</span>
        <span class="text-2xl font-bold text-indigo-600 mt-1 block">{{ $totalItemQty }}</span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
        <i class="fas fa-tshirt"></i>
      </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center justify-between">
      <div>
        <span class="text-xxs font-bold text-slate-400 uppercase tracking-wider block">Total Nominal</span>
        <span class="text-xl font-bold text-emerald-600 mt-1 block">Rp {{ number_format($totalNominal, 0, ',', '.') }}</span>
      </div>
      <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
        <i class="fas fa-money-bill-wave"></i>
      </div>
    </div>
  </div>

  {{-- Filters --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4 no-print">
    <form method="GET" action="{{ route('petugas.seragam.laporan') }}" class="flex flex-wrap items-center gap-3">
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
      <select name="status" class="text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-600">
        <option value="">-- Semua Status --</option>
        <option value="dipesan" {{ request('status') === 'dipesan' ? 'selected' : '' }}>Dipesan</option>
        <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
      </select>
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama / no daftar..."
             class="px-3 py-2 text-xs border border-slate-200 rounded-xl w-52 bg-white text-slate-700">
      <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition">Filter</button>
      @if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'status', 'search']))
        <a href="{{ route('petugas.seragam.laporan') }}" class="text-xs text-slate-500 hover:text-slate-700 font-semibold">Reset</a>
      @endif
    </form>

    <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">
      <i class="fas fa-print"></i> Cetak Laporan
    </button>
  </div>

  {{-- Rekapitulasi per Item & Ukuran --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
      <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
        <i class="fas fa-boxes text-teal-600"></i> Rekapitulasi Kebutuhan per Item &amp; Ukuran
      </h3>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xxs font-bold">
            <th class="py-3 px-4 w-12">No</th>
            <th class="py-3 px-4">Nama Barang</th>
            <th class="py-3 px-4 text-center">Varian</th>
            <th class="py-3 px-4 text-center">Ukuran</th>
            <th class="py-3 px-4 text-center">Total Qty</th>
            <th class="py-3 px-4 text-right">Total Nominal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($rekapItems as $idx => $rekap)
          <tr>
            <td class="py-2.5 px-4 text-slate-400">{{ $idx + 1 }}</td>
            <td class="py-2.5 px-4 font-bold text-slate-800">{{ $rekap->nama_item }}</td>
            <td class="py-2.5 px-4 text-center">{{ $rekap->varian ? ucfirst($rekap->varian) : '-' }}</td>
            <td class="py-2.5 px-4 text-center">
              @if($rekap->ukuran)
                <span class="px-2 py-0.5 rounded bg-teal-50 text-teal-700 font-bold">{{ $rekap->ukuran }}</span>
              @else
                <span class="text-slate-300">-</span>
              @endif
            </td>
            <td class="py-2.5 px-4 text-center font-bold text-indigo-700">{{ $rekap->total_qty }}</td>
            <td class="py-2.5 px-4 text-right font-bold text-slate-800">Rp {{ number_format($rekap->total_subtotal, 0, ',', '.') }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data item terpesan.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Daftar Transaksi Pemesanan --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
      <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
        <i class="fas fa-list text-teal-600"></i> Daftar Transaksi Pemesanan Seragam
      </h3>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xxs font-bold">
            <th class="py-3 px-4">Kode</th>
            <th class="py-3 px-4">Tanggal</th>
            <th class="py-3 px-4">Pemesan</th>
            <th class="py-3 px-4">Rincian Item</th>
            <th class="py-3 px-4 text-right">Total</th>
            <th class="py-3 px-4 text-center">Status</th>
            <th class="py-3 px-4 text-center no-print">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($pesanans as $order)
          <tr>
            <td class="py-3 px-4 font-mono font-bold text-teal-700">{{ $order->kode_pemesanan }}</td>
            <td class="py-3 px-4 text-slate-600">{{ $order->tanggal_pesan->format('d/m/Y') }}</td>
            <td class="py-3 px-4">
              <span class="font-bold text-slate-800 block">{{ $order->nama_pemesan }}</span>
              <span class="text-xxs text-slate-400">{{ $order->no_daftar ?? 'Manual' }} {{ $order->jurusan ? '• ' . $order->jurusan : '' }}</span>
            </td>
            <td class="py-3 px-4">
              <div class="flex flex-wrap gap-1">
                @foreach($order->items as $it)
                  <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-xxs">
                    {{ $it->qty }}x {{ $it->nama_item }}
                    @if($it->varian) ({{ ucfirst($it->varian) }}) @endif
                    @if($it->ukuran) [{{ $it->ukuran }}] @endif
                  </span>
                @endforeach
              </div>
            </td>
            <td class="py-3 px-4 text-right font-bold text-slate-800">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-center">
              <span class="px-2 py-0.5 rounded-full text-xxs font-bold uppercase
                {{ $order->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                {{ $order->status }}
              </span>
            </td>
            <td class="py-3 px-4 text-center no-print">
              <a href="{{ route('petugas.seragam.bukti', $order->id) }}" target="_blank"
                 class="inline-flex items-center gap-1 px-2.5 py-1 bg-teal-50 hover:bg-teal-100 text-teal-700 rounded-lg font-bold">
                <i class="fas fa-print"></i> Bukti
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada transaksi pemesanan seragam.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

<style>
@media print {
  .no-print { display: none !important; }
  aside, header { display: none !important; }
  #main-content-petugas { margin-left: 0 !important; }
}
</style>
@endsection


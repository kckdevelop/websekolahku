@extends('layouts.petugas')
@section('title', $pendaftaran ? 'Pemesanan Seragam – ' . $pendaftaran->nama_lengkap : 'Pemesanan Seragam Manual')
@section('subtitle', $pendaftaran ? 'No Daftar: ' . $pendaftaran->no_daftar . ' | ' . ($pendaftaran->diterima_di_jurusan ?? $pendaftaran->pilihan_jurusan_1) : 'Input pemesanan seragam baru (Umum / Non-PPDB)')

@section('content')
<div class="space-y-6">

  <div class="flex items-center justify-between flex-wrap gap-3">
    <a href="{{ route('petugas.seragam.dashboard') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
      <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
    <a href="{{ route('petugas.seragam.items') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold rounded-xl transition">
      <i class="fas fa-sliders-h text-teal-600"></i> Pengaturan Point Item
    </a>
  </div>

  {{-- Info Siswa (jika dari PPDB) --}}
  @if($pendaftaran)
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 text-xs">
      <div>
        <span class="text-slate-400 block">No. Pendaftaran</span>
        <span class="font-mono font-bold text-blue-600 text-sm">{{ $pendaftaran->no_daftar }}</span>
      </div>
      <div>
        <span class="text-slate-400 block">Nama Calon Siswa</span>
        <span class="font-bold text-slate-800 text-sm">{{ $pendaftaran->nama_lengkap }}</span>
      </div>
      <div>
        <span class="text-slate-400 block">Jurusan</span>
        <span class="font-bold text-purple-700 uppercase">{{ $pendaftaran->diterima_di_jurusan ?? $pendaftaran->pilihan_jurusan_1 ?? '-' }}</span>
      </div>
      <div>
        <span class="text-slate-400 block">No. HP / Asal Sekolah</span>
        <span class="font-semibold text-slate-700">{{ $pendaftaran->no_hp ?? $pendaftaran->no_hp_ortu ?? '-' }}</span>
        <span class="block text-slate-400 text-xxs">{{ $pendaftaran->asal_sekolah }}</span>
      </div>
      <div>
        <span class="text-slate-400 block">Ukuran Seragam (Kesehatan)</span>
        @if($pendaftaran->ukuran_seragam)
          <span class="inline-flex items-center gap-1 mt-0.5 px-2.5 py-0.5 rounded-lg bg-teal-100 text-teal-800 font-extrabold text-sm">
            <i class="fas fa-ruler text-xs"></i> {{ $pendaftaran->ukuran_seragam }}
          </span>
        @else
          <span class="font-semibold text-slate-400">Belum diisi</span>
        @endif
      </div>
    </div>
  </div>
  @endif

  {{-- Riwayat Pemesanan Sebelumnya (jika ada) --}}
  @if($pesanans->isNotEmpty())
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
      <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
        <i class="fas fa-history text-teal-600"></i> Riwayat Pemesanan Seragam ({{ $pesanans->count() }})
      </h3>
    </div>
    <div class="divide-y divide-slate-100">
      @foreach($pesanans as $order)
      <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1.5 flex-1">
          <div class="flex flex-wrap items-center gap-2">
            <span class="font-mono font-bold text-teal-700 text-sm">{{ $order->kode_pemesanan }}</span>
            <span class="text-xs text-slate-400">• {{ $order->tanggal_pesan->format('d M Y') }}</span>
            <span class="px-2 py-0.5 rounded-full text-xxs font-bold uppercase
              {{ $order->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : ($order->status === 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
              {{ $order->status }}
            </span>
          </div>
          <div class="flex flex-wrap gap-1.5">
            @foreach($order->items as $it)
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xxs">
                <strong>{{ $it->qty }}x</strong> {{ $it->nama_item }}
                @if($it->varian) <span class="text-indigo-600 font-semibold">({{ ucfirst($it->varian) }})</span> @endif
                @if($it->ukuran) <span class="text-teal-700 font-bold">[{{ $it->ukuran }}]</span> @endif
              </span>
            @endforeach
          </div>
          @if($order->catatan)
            <p class="text-xxs text-slate-500 italic">Catatan: {{ $order->catatan }}</p>
          @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <div class="text-right mr-2">
            <span class="font-bold text-slate-800 text-sm block">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
            <span class="text-xxs font-semibold {{ $order->status_pembayaran === 'lunas' ? 'text-emerald-600' : ($order->status_pembayaran === 'cicilan' ? 'text-blue-600' : 'text-rose-600') }}">
              Terbayar: Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
              @if($order->sisa_bayar > 0)
                • Sisa: Rp {{ number_format($order->sisa_bayar, 0, ',', '.') }}
              @endif
            </span>
          </div>

          <span class="px-2.5 py-1 rounded-full text-xxs font-bold uppercase
            {{ $order->status_pembayaran === 'lunas' ? 'bg-emerald-100 text-emerald-700' : ($order->status_pembayaran === 'cicilan' ? 'bg-blue-100 text-blue-700' : 'bg-rose-100 text-rose-700') }}">
            {{ $order->status_pembayaran === 'lunas' ? 'Lunas' : ($order->status_pembayaran === 'cicilan' ? 'Cicilan' : 'Belum Bayar') }}
          </span>

          <form method="POST" action="{{ route('petugas.seragam.pesanan.status', $order->id) }}" class="inline-flex">
            @csrf @method('PATCH')
            <select name="status" onchange="this.form.submit()"
                    class="text-xs border border-slate-200 rounded-lg px-2 py-1.5 bg-white text-slate-700 font-semibold">
              <option value="dipesan" {{ $order->status === 'dipesan' ? 'selected' : '' }}>Dipesan</option>
              <option value="diproses" {{ $order->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
              <option value="selesai" {{ $order->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
          </form>

          <a href="{{ route('petugas.seragam.bukti', $order->id) }}" target="_blank"
             class="inline-flex items-center gap-1 px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-xs font-bold transition">
            <i class="fas fa-print"></i> Cetak Bukti
          </a>

          <a href="{{ route('petugas.seragam.pesanan.edit', $order->id) }}"
             class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg text-xs font-bold transition">
            <i class="fas fa-edit"></i> Edit
          </a>

          <form method="POST" action="{{ route('petugas.seragam.pesanan.destroy', $order->id) }}"
                onsubmit="return confirm('Hapus pemesanan {{ $order->kode_pemesanan }}?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-bold transition">
              <i class="fas fa-trash"></i>
            </button>
          </form>
        </div>
      </div>

      {{-- Sub-section: Rekap & Input Pembayaran per Pesanan --}}
      <div class="px-5 pb-5 pt-2 bg-slate-50/70 border-t border-slate-100 space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
          <div class="text-xs font-bold text-slate-700 flex items-center gap-2">
            <i class="fas fa-wallet text-emerald-600"></i>
            <span>Riwayat Pembayaran ({{ $order->pembayarans->count() }}x)</span>
          </div>

          @if($order->sisa_bayar > 0)
          <form method="POST" action="{{ route('petugas.seragam.pembayaran.store', $order->id) }}"
                class="flex flex-wrap items-center gap-2 text-xs">
            @csrf
            <input type="date" name="tanggal_bayar" value="{{ date('Y-m-d') }}" required
                   class="px-2.5 py-1.5 border border-slate-200 rounded-lg bg-white text-slate-700">
            <input type="number" name="nominal" min="1" placeholder="Nominal bayar..." required
                   value="{{ $order->sisa_bayar }}"
                   class="w-36 px-2.5 py-1.5 border border-slate-200 rounded-lg bg-white text-slate-800 font-bold">
            <select name="metode" class="px-2.5 py-1.5 border border-slate-200 rounded-lg bg-white text-slate-700">
              <option value="tunai">Tunai</option>
              <option value="transfer">Transfer</option>
            </select>
            <input type="text" name="keterangan" placeholder="Keterangan (opsional)"
                   class="w-40 px-2.5 py-1.5 border border-slate-200 rounded-lg bg-white text-slate-700">
            <button type="submit"
                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold transition">
              <i class="fas fa-plus-circle"></i> Catat Bayar
            </button>
          </form>
          @endif
        </div>

        @if($order->pembayarans->isNotEmpty())
        <div class="overflow-x-auto bg-white rounded-xl border border-slate-200/70">
          <table class="w-full text-left border-collapse text-xxs">
            <thead>
              <tr class="bg-slate-50 text-slate-500 uppercase border-b border-slate-100">
                <th class="py-2 px-3">Tanggal</th>
                <th class="py-2 px-3">Metode</th>
                <th class="py-2 px-3">Keterangan</th>
                <th class="py-2 px-3">Petugas</th>
                <th class="py-2 px-3 text-right">Nominal</th>
                <th class="py-2 px-3 text-center w-12">Hapus</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @foreach($order->pembayarans as $bayar)
              <tr>
                <td class="py-2 px-3 text-slate-700">{{ $bayar->tanggal_bayar->format('d/m/Y') }}</td>
                <td class="py-2 px-3 uppercase font-semibold text-slate-600">{{ $bayar->metode }}</td>
                <td class="py-2 px-3 text-slate-500">{{ $bayar->keterangan ?? '-' }}</td>
                <td class="py-2 px-3 text-slate-500">{{ $bayar->petugas }}</td>
                <td class="py-2 px-3 text-right font-bold text-emerald-700">Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                <td class="py-2 px-3 text-center">
                  <form method="POST" action="{{ route('petugas.seragam.pembayaran.destroy', $bayar->id) }}"
                        onsubmit="return confirm('Hapus riwayat pembayaran Rp {{ number_format($bayar->nominal, 0, ',', '.') }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-rose-500 hover:text-rose-700 p-1">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @endif
      </div>
      @endforeach
    </div>
  </div>
  @endif

  {{-- Form Buat Pemesanan Baru --}}
  <form method="POST" action="{{ $pendaftaran ? route('petugas.seragam.store', $pendaftaran->id) : route('petugas.seragam.manual.store') }}" id="form-pemesanan-seragam">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

      {{-- Kiri: Daftar Point Item Seragam --}}
      <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col max-h-[720px]">
        <div class="p-4 border-b border-slate-100 bg-slate-50 space-y-2">
          <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
            <i class="fas fa-th-list text-teal-600"></i> Pilih Point Item Seragam
          </h3>
          <div class="flex gap-2">
            <input type="text" id="filter-item-search" placeholder="Cari nama barang..."
                   class="flex-1 px-3 py-1.5 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-300 bg-white">
            <select id="filter-item-kategori" class="px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg bg-white text-slate-600">
              <option value="">Semua Kategori</option>
              @foreach($items->pluck('kategori')->unique() as $kat)
                <option value="{{ $kat }}">{{ $kat }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="overflow-y-auto divide-y divide-slate-100 p-2 space-y-1 flex-1" id="catalog-list">
          @foreach($items as $item)
          <div class="catalog-item p-2.5 rounded-xl hover:bg-teal-50/50 transition flex items-center justify-between gap-2 border border-transparent hover:border-teal-100"
               data-nama="{{ strtolower($item->nama) }}"
               data-kategori="{{ $item->kategori }}">
            <div class="min-w-0 flex-1">
              <p class="text-xs font-bold text-slate-800 truncate">{{ $item->nama }}</p>
              <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-xxs">
                <span class="text-slate-400">{{ $item->kategori }}</span>
                <span class="text-emerald-600 font-bold">Standar: Rp {{ number_format($item->harga_standar, 0, ',', '.') }}</span>
                @if($item->harga_jumbo)
                  <span class="text-indigo-600 font-bold">| Jumbo: Rp {{ number_format($item->harga_jumbo, 0, ',', '.') }}</span>
                @endif
                @if($item->punya_ukuran)
                  <span class="px-1.5 py-0.2 bg-teal-100 text-teal-700 rounded font-semibold">Ukuran Baju</span>
                @endif
                @if($item->wajib)
                  <span class="px-1.5 py-0.2 bg-rose-100 text-rose-700 rounded font-bold">Wajib</span>
                @endif
              </div>
            </div>
            @php
              $itemPayload = [
                'id'            => $item->id,
                'nama'          => $item->nama,
                'harga_standar' => $item->harga_standar,
                'harga_jumbo'   => $item->harga_jumbo,
                'punya_ukuran'  => $item->punya_ukuran,
                'wajib'         => $item->wajib,
              ];
            @endphp
            <button type="button"
                    data-item="{{ json_encode($itemPayload) }}"
                    data-ukuran="{{ json_encode($item->daftar_ukuran) }}"
                    data-wajib="{{ $item->wajib ? '1' : '0' }}"
                    onclick="addOrderItemFromBtn(this)"
                    class="catalog-add-btn px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-xs font-bold transition flex-shrink-0">
              <i class="fas fa-plus"></i> Tambah
            </button>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Kanan: Keranjang & Detail Pemesan --}}
      <div class="lg:col-span-7 space-y-5">

        @if(!$pendaftaran)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-4">
          <div class="flex items-center justify-between gap-2">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fas fa-user text-teal-600"></i> Data Pemesan
            </h3>
            <span class="text-xxs text-slate-400">Cari berdasarkan No. Pendaftaran</span>
          </div>

          {{-- Pencarian Nomor Pendaftaran --}}
          <div class="relative">
            <div class="flex gap-2">
              <div class="relative flex-1">
                <input type="text" id="search-no-daftar"
                       placeholder="Ketik No. Pendaftaran atau Nama Siswa (misal: MSB26-03-359)..."
                       autocomplete="off"
                       class="w-full pl-9 pr-3 py-2.5 text-xs border border-teal-200 rounded-xl bg-teal-50/30 focus:outline-none focus:ring-2 focus:ring-teal-400">
                <i class="fas fa-search absolute left-3 top-3 text-teal-600 text-xs"></i>
              </div>
              <button type="button" id="btn-cari-pendaftar"
                      class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl transition">
                Cari
              </button>
              <button type="button" id="btn-reset-pemesan" onclick="resetPemesan()"
                      class="hidden px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                Reset
              </button>
            </div>
            <div id="search-pendaftar-results"
                 class="hidden absolute z-20 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto divide-y divide-slate-100">
            </div>
          </div>

          <input type="hidden" name="pendaftaran_id" id="input-pendaftaran-id" value="{{ old('pendaftaran_id') }}">

          <div id="selected-pendaftar-banner" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-emerald-800">
              <i class="fas fa-check-circle text-emerald-600"></i>
              <span>Data pendaftar ditemukan &amp; dipilih. Silakan lanjutkan pengisian rincian pesanan di bawah.</span>
            </div>
            <span id="selected-pendaftar-ukuran" class="hidden inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-teal-600 text-white font-bold text-xxs"></span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="block font-semibold text-slate-600 mb-1">No. Pendaftaran</label>
              <input type="text" name="no_daftar" id="input-no-daftar" value="{{ old('no_daftar') }}" placeholder="Otomatis terisi / isi manual"
                     class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300 bg-slate-50/50">
            </div>
            <div>
              <label class="block font-semibold text-slate-600 mb-1">Nama Pemesan <span class="text-red-500">*</span></label>
              <input type="text" name="nama_pemesan" id="input-nama-pemesan" required value="{{ old('nama_pemesan') }}" placeholder="Otomatis terisi / isi manual"
                     class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300 bg-slate-50/50">
            </div>
            <div>
              <label class="block font-semibold text-slate-600 mb-1">Jurusan / Kelas</label>
              <input type="text" name="jurusan" id="input-jurusan" value="{{ old('jurusan') }}" placeholder="Otomatis terisi / isi manual"
                     class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300 bg-slate-50/50">
            </div>
            <div>
              <label class="block font-semibold text-slate-600 mb-1">No. HP</label>
              <input type="text" name="no_hp" id="input-no-hp" value="{{ old('no_hp') }}" placeholder="Otomatis terisi / isi manual"
                     class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300 bg-slate-50/50">
            </div>
          </div>
        </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
          <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
              <i class="fas fa-shopping-bag text-teal-600"></i> Rincian Item Pemesanan
            </h3>
            <span id="cart-count-badge" class="px-2.5 py-0.5 rounded-full bg-teal-100 text-teal-700 text-xxs font-bold">0 item</span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xxs uppercase font-bold">
                  <th class="py-2.5 px-3">Nama Barang</th>
                  <th class="py-2.5 px-2">Varian</th>
                  <th class="py-2.5 px-2">Ukuran</th>
                  <th class="py-2.5 px-2 text-center w-16">Qty</th>
                  <th class="py-2.5 px-3 text-right">Subtotal</th>
                  <th class="py-2.5 px-2 w-8"></th>
                </tr>
              </thead>
              <tbody id="cart-tbody" class="divide-y divide-slate-100">
                <tr id="cart-empty-row">
                  <td colspan="6" class="py-8 text-center text-slate-400">
                    Belum ada item dipilih. Klik <strong>+ Tambah</strong> di daftar sebelah kiri.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="p-5 bg-slate-50 border-t border-slate-100 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Tanggal Pemesanan <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_pesan" required value="{{ old('tanggal_pesan', date('Y-m-d')) }}"
                       class="w-full px-3 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-teal-300">
              </div>
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Catatan (opsional)</label>
                <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Catatan ukuran/jahit/pengambilan..."
                       class="w-full px-3 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-teal-300">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs pt-3 border-t border-slate-200/70">
              <div>
                <div class="flex items-center justify-between mb-1">
                  <label class="font-semibold text-slate-600">Pembayaran Awal (opsional)</label>
                  <button type="button" onclick="isiLunas()" class="text-xxs font-bold text-teal-600 hover:text-teal-700">
                    Isi Lunas
                  </button>
                </div>
                <input type="number" name="pembayaran_awal" id="input-pembayaran-awal" min="0" value="{{ old('pembayaran_awal', 0) }}"
                       placeholder="0 = Belum Bayar"
                       class="w-full px-3 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-teal-300 font-bold text-emerald-700">
              </div>
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Metode Bayar</label>
                <select name="metode_bayar" class="w-full px-3 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-teal-300">
                  <option value="tunai" {{ old('metode_bayar') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                  <option value="transfer" {{ old('metode_bayar') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                </select>
              </div>
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Ket. Pembayaran</label>
                <input type="text" name="keterangan_bayar" value="{{ old('keterangan_bayar') }}" placeholder="DP / Lunas / dll..."
                       class="w-full px-3 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-teal-300">
              </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-200">
              <div>
                <span class="text-xs text-slate-500 block">Total Harga Pemesanan</span>
                <span id="grand-total-display" class="text-2xl font-extrabold text-teal-700">Rp 0</span>
              </div>
              <button type="submit" id="btn-submit-order" disabled
                      class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-sm font-bold rounded-xl shadow-sm transition">
                <i class="fas fa-save"></i> Simpan &amp; Cetak Bukti
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </form>

</div>

<script>
let rowIndex = 0;
let priorityUkuran = @json(trim((string) ($pendaftaran?->ukuran_seragam ?? '')));

function escapeHtml(str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function normalizeUkuran(u) {
  const val = String(u || '').trim().toUpperCase();
  const aliases = {
    '2XL': 'XXL',
    '3XL': 'XXXL',
    '4XL': 'XXXXL',
    '5XL': 'XXXXXL',
    '6XL': 'XXXXXXL',
  };
  return aliases[val] || val;
}

function buildUkuranOptionsHtml(ukuranList, priority) {
  const p = String(priority || '').trim();
  if (!p) {
    return ukuranList.map(u => `<option value="${escapeHtml(u)}">${escapeHtml(u)}</option>`).join('');
  }

  const pNorm = normalizeUkuran(p);
  let matchedIdx = ukuranList.findIndex(u => String(u).trim().toLowerCase() === p.toLowerCase());
  if (matchedIdx === -1) {
    matchedIdx = ukuranList.findIndex(u => normalizeUkuran(u) === pNorm);
  }

  const options = [];
  if (matchedIdx !== -1) {
    const matchedVal = ukuranList[matchedIdx];
    options.push(`<option value="${escapeHtml(matchedVal)}" selected>${escapeHtml(matchedVal)} ★ (Prioritas Kesehatan)</option>`);
    ukuranList.forEach((u, i) => {
      if (i !== matchedIdx) {
        options.push(`<option value="${escapeHtml(u)}">${escapeHtml(u)}</option>`);
      }
    });
  } else {
    options.push(`<option value="${escapeHtml(p)}" selected>${escapeHtml(p)} ★ (Prioritas Kesehatan)</option>`);
    ukuranList.forEach(u => {
      options.push(`<option value="${escapeHtml(u)}">${escapeHtml(u)}</option>`);
    });
  }

  return options.join('');
}

function applyPriorityUkuranToCart() {
  const isJumbo = priorityUkuran.toLowerCase() === 'jumbo';
  document.querySelectorAll('#cart-tbody tr.order-row').forEach(row => {
    const ukuranSel = row.querySelector('.ukuran-select');
    if (ukuranSel && ukuranSel.dataset.ukuranList) {
      const list = JSON.parse(ukuranSel.dataset.ukuranList);
      ukuranSel.innerHTML = buildUkuranOptionsHtml(list, priorityUkuran);
    }
    const varianSel = row.querySelector('.varian-select');
    if (varianSel && isJumbo) {
      varianSel.value = 'jumbo';
      recalcRow(varianSel);
    }
  });
  recalcTotals();
}

function formatRupiah(num) {
  return 'Rp ' + Number(num).toLocaleString('id-ID');
}

function addOrderItemFromBtn(btn) {
  const item = JSON.parse(btn.dataset.item);
  const ukuranList = JSON.parse(btn.dataset.ukuran);
  addOrderItem(item, ukuranList);
}

function addOrderItem(item, ukuranList) {
  const tbody = document.getElementById('cart-tbody');
  const emptyRow = document.getElementById('cart-empty-row');
  if (emptyRow) emptyRow.classList.add('hidden');

  const idx = rowIndex++;
  const hasJumbo = item.harga_jumbo !== null && Number(item.harga_jumbo) > 0;
  const hasUkuran = Boolean(item.punya_ukuran) && Array.isArray(ukuranList) && ukuranList.length > 0;
  const isPriorityJumbo = priorityUkuran.toLowerCase() === 'jumbo';
  const initialUnitPrice = (hasJumbo && isPriorityJumbo) ? item.harga_jumbo : item.harga_standar;

  let varianHtml = '<span class="text-slate-400 text-xxs">Standar</span>';
  if (hasJumbo) {
    varianHtml = `
      <select name="items[${idx}][varian]" onchange="recalcRow(this)"
              class="varian-select px-2 py-1 border border-slate-200 rounded-lg bg-white text-xs font-semibold text-slate-700">
        <option value="standar" data-harga="${item.harga_standar}" ${!isPriorityJumbo ? 'selected' : ''}>Standar (${formatRupiah(item.harga_standar)})</option>
        <option value="jumbo" data-harga="${item.harga_jumbo}" ${isPriorityJumbo ? 'selected' : ''}>Jumbo (${formatRupiah(item.harga_jumbo)})</option>
      </select>
    `;
  }

  let ukuranHtml = '<span class="text-slate-300">-</span>';
  if (hasUkuran) {
    const opts = buildUkuranOptionsHtml(ukuranList, priorityUkuran);
    ukuranHtml = `
      <select name="items[${idx}][ukuran]" required
              data-ukuran-list="${escapeHtml(JSON.stringify(ukuranList))}"
              class="ukuran-select px-2 py-1 border border-teal-200 rounded-lg bg-teal-50/50 text-xs font-bold text-teal-800">
        ${opts}
      </select>
    `;
  }

  const tr = document.createElement('tr');
  tr.className = 'order-row';
  tr.dataset.hargaStandar = item.harga_standar;
  const wajibBadge = item.wajib ? '<span class="ml-1 px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 text-xxs font-bold">Wajib</span>' : '';
  tr.innerHTML = `
    <td class="py-2.5 px-3">
      <input type="hidden" name="items[${idx}][seragam_item_id]" value="${item.id}">
      <span class="font-bold text-slate-800 block">${item.nama}${wajibBadge}</span>
      <span class="text-xxs text-slate-400 unit-price-label">${formatRupiah(initialUnitPrice)}</span>
    </td>
    <td class="py-2.5 px-2">${varianHtml}</td>
    <td class="py-2.5 px-2">${ukuranHtml}</td>
    <td class="py-2.5 px-2 text-center">
      <input type="number" name="items[${idx}][qty]" value="1" min="1" max="100" required
             oninput="recalcTotals()"
             class="qty-input w-14 px-2 py-1 text-center border border-slate-200 rounded-lg font-bold text-slate-800">
    </td>
    <td class="py-2.5 px-3 text-right font-bold text-teal-700 subtotal-cell">${formatRupiah(initialUnitPrice)}</td>
    <td class="py-2.5 px-2 text-center">
      <button type="button" onclick="removeOrderRow(this)" class="text-rose-500 hover:text-rose-700 p-1">
        <i class="fas fa-times"></i>
      </button>
    </td>
  `;

  tbody.appendChild(tr);
  recalcTotals();
}

function recalcRow(selectEl) {
  const row = selectEl.closest('tr');
  const selectedOpt = selectEl.options[selectEl.selectedIndex];
  const harga = Number(selectedOpt.dataset.harga);
  row.querySelector('.unit-price-label').textContent = formatRupiah(harga);
  recalcTotals();
}

function removeOrderRow(btn) {
  btn.closest('tr').remove();
  recalcTotals();
}

function recalcTotals() {
  const rows = document.querySelectorAll('#cart-tbody tr.order-row');
  const emptyRow = document.getElementById('cart-empty-row');
  const submitBtn = document.getElementById('btn-submit-order');
  const badge = document.getElementById('cart-count-badge');

  let grandTotal = 0;
  let totalQty = 0;

  rows.forEach(row => {
    const varianSel = row.querySelector('.varian-select');
    let unitPrice = Number(row.dataset.hargaStandar);
    if (varianSel) {
      unitPrice = Number(varianSel.options[varianSel.selectedIndex].dataset.harga);
    }
    const qty = Math.max(1, Number(row.querySelector('.qty-input').value || 1));
    const sub = unitPrice * qty;
    row.querySelector('.subtotal-cell').textContent = formatRupiah(sub);
    grandTotal += sub;
    totalQty += qty;
  });

  if (emptyRow) emptyRow.classList.toggle('hidden', rows.length > 0);
  submitBtn.disabled = rows.length === 0;
  badge.textContent = totalQty + ' item';
  const grandTotalEl = document.getElementById('grand-total-display');
  grandTotalEl.textContent = formatRupiah(grandTotal);
  grandTotalEl.dataset.total = grandTotal;
}

function isiLunas() {
  const grandTotalEl = document.getElementById('grand-total-display');
  const inputBayar = document.getElementById('input-pembayaran-awal');
  if (grandTotalEl && inputBayar) {
    inputBayar.value = Number(grandTotalEl.dataset.total || 0);
  }
}

// Catalog Filter
document.addEventListener('DOMContentLoaded', function() {
  const searchEl = document.getElementById('filter-item-search');
  const katEl = document.getElementById('filter-item-kategori');

  function filterCatalog() {
    const q = searchEl.value.trim().toLowerCase();
    const k = katEl.value;
    document.querySelectorAll('#catalog-list .catalog-item').forEach(el => {
      const matchName = !q || el.dataset.nama.includes(q);
      const matchKat = !k || el.dataset.kategori === k;
      el.classList.toggle('hidden', !(matchName && matchKat));
    });
  }

  searchEl.addEventListener('input', filterCatalog);
  katEl.addEventListener('change', filterCatalog);

  // Otomatis pilih item yang bersifat wajib dibeli
  document.querySelectorAll('.catalog-add-btn[data-wajib="1"]').forEach(btn => {
    addOrderItemFromBtn(btn);
  });

  // Pencarian pendaftar berdasarkan Nomor Pendaftaran
  const searchPendaftarInput = document.getElementById('search-no-daftar');
  const btnCariPendaftar = document.getElementById('btn-cari-pendaftar');
  const resultsBox = document.getElementById('search-pendaftar-results');
  let pendaftarTimer;

  function cariPendaftar() {
    if (!searchPendaftarInput || !resultsBox) return;
    const q = searchPendaftarInput.value.trim();
    if (!q) {
      resultsBox.classList.add('hidden');
      return;
    }

    fetch(`{{ route('petugas.seragam.cari-pendaftar') }}?q=${encodeURIComponent(q)}`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(res => res.json())
      .then(rows => {
        if (!rows.length) {
          resultsBox.innerHTML = '<div class="p-3 text-xs text-slate-400 text-center">Nomor pendaftaran / nama tidak ditemukan. Anda dapat mengisi data pemesan secara manual di bawah.</div>';
          resultsBox.classList.remove('hidden');
          return;
        }

        resultsBox.innerHTML = '';
        rows.forEach(p => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'w-full text-left px-4 py-2.5 hover:bg-teal-50 transition flex items-center justify-between gap-2 text-xs';
          btn.innerHTML = `
            <div>
              <span class="font-mono font-bold text-teal-700">${p.no_daftar || '-'}</span>
              <span class="font-bold text-slate-800 ml-2">${p.nama_lengkap}</span>
              <span class="block text-xxs text-slate-400">${p.asal_sekolah || ''}</span>
            </div>
            <span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 font-bold text-xxs uppercase">${p.jurusan || '-'}</span>
          `;
          btn.addEventListener('click', () => pilihPendaftar(p));
          resultsBox.appendChild(btn);
        });
        resultsBox.classList.remove('hidden');
      });
  }

  function pilihPendaftar(p) {
    document.getElementById('input-pendaftaran-id').value = p.id;
    document.getElementById('input-no-daftar').value = p.no_daftar || '';
    document.getElementById('input-nama-pemesan').value = p.nama_lengkap || '';
    document.getElementById('input-jurusan').value = p.jurusan || '';
    document.getElementById('input-no-hp').value = p.no_hp || '';
    document.getElementById('selected-pendaftar-banner').classList.remove('hidden');
    document.getElementById('btn-reset-pemesan').classList.remove('hidden');
    resultsBox.classList.add('hidden');

    priorityUkuran = (p.ukuran_seragam || '').trim();
    const ukuranBadge = document.getElementById('selected-pendaftar-ukuran');
    if (ukuranBadge) {
      if (priorityUkuran) {
        ukuranBadge.innerHTML = `<i class="fas fa-ruler"></i> Ukuran Kesehatan: ${escapeHtml(priorityUkuran)}`;
        ukuranBadge.classList.remove('hidden');
      } else {
        ukuranBadge.classList.add('hidden');
      }
    }
    applyPriorityUkuranToCart();

    const cartEl = document.getElementById('cart-tbody');
    if (cartEl) {
      cartEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }

  window.resetPemesan = function() {
    document.getElementById('input-pendaftaran-id').value = '';
    document.getElementById('input-no-daftar').value = '';
    document.getElementById('input-nama-pemesan').value = '';
    document.getElementById('input-jurusan').value = '';
    document.getElementById('input-no-hp').value = '';
    document.getElementById('selected-pendaftar-banner').classList.add('hidden');
    document.getElementById('btn-reset-pemesan').classList.add('hidden');
    const ukuranBadge = document.getElementById('selected-pendaftar-ukuran');
    if (ukuranBadge) ukuranBadge.classList.add('hidden');
    priorityUkuran = '';
    applyPriorityUkuranToCart();
    if (searchPendaftarInput) {
      searchPendaftarInput.value = '';
      searchPendaftarInput.focus();
    }
  };

  if (searchPendaftarInput) {
    searchPendaftarInput.addEventListener('input', () => {
      clearTimeout(pendaftarTimer);
      pendaftarTimer = setTimeout(cariPendaftar, 300);
    });
    searchPendaftarInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        cariPendaftar();
      }
    });
  }
  if (btnCariPendaftar) {
    btnCariPendaftar.addEventListener('click', cariPendaftar);
  }
});
</script>
@endsection


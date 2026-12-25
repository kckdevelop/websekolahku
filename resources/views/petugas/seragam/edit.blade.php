@extends('layouts.petugas')
@section('title', 'Edit Pemesanan Seragam – ' . $pesanan->kode_pemesanan)
@section('subtitle', 'Ubah rincian item, varian, ukuran, qty, atau status pemesanan')

@section('content')
<div class="space-y-6">

  <div class="flex items-center justify-between flex-wrap gap-3">
    <a href="{{ route('petugas.seragam.laporan') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
      <i class="fas fa-arrow-left"></i> Kembali ke Laporan
    </a>
    <a href="{{ route('petugas.seragam.bukti', $pesanan->id) }}" target="_blank"
       class="inline-flex items-center gap-2 px-4 py-2 bg-teal-50 hover:bg-teal-100 text-teal-700 text-xs font-bold rounded-xl transition">
      <i class="fas fa-print"></i> Cetak Bukti
    </a>
  </div>

  @if($pesanan->pendaftaran)
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
      <div>
        <span class="text-slate-400 block">Kode Pemesanan</span>
        <span class="font-mono font-bold text-teal-700 text-sm">{{ $pesanan->kode_pemesanan }}</span>
      </div>
      <div>
        <span class="text-slate-400 block">Nama Calon Siswa</span>
        <span class="font-bold text-slate-800 text-sm">{{ $pesanan->nama_pemesan }}</span>
      </div>
      <div>
        <span class="text-slate-400 block">No. Pendaftaran</span>
        <span class="font-mono font-bold text-blue-600">{{ $pesanan->no_daftar ?? '-' }}</span>
      </div>
      <div>
        <span class="text-slate-400 block">Jurusan</span>
        <span class="font-bold text-purple-700 uppercase">{{ $pesanan->jurusan ?? '-' }}</span>
      </div>
    </div>
  </div>
  @endif

  <form method="POST" action="{{ route('petugas.seragam.pesanan.update', $pesanan->id) }}" id="form-edit-seragam">
    @csrf @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

      {{-- Kiri: Daftar Point Item Seragam --}}
      <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col max-h-[720px]">
        <div class="p-4 border-b border-slate-100 bg-slate-50 space-y-2">
          <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
            <i class="fas fa-th-list text-teal-600"></i> Tambah Point Item Seragam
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
                    onclick="addOrderItemFromBtn(this)"
                    class="px-3 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-xs font-bold transition flex-shrink-0">
              <i class="fas fa-plus"></i> Tambah
            </button>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Kanan: Keranjang & Detail Pemesan --}}
      <div class="lg:col-span-7 space-y-5">

        @if(!$pesanan->pendaftaran_id)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
          <h3 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
            <i class="fas fa-user text-teal-600"></i> Data Pemesan
          </h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="block font-semibold text-slate-600 mb-1">Nama Pemesan <span class="text-red-500">*</span></label>
              <input type="text" name="nama_pemesan" required value="{{ old('nama_pemesan', $pesanan->nama_pemesan) }}"
                     class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
            </div>
            <div>
              <label class="block font-semibold text-slate-600 mb-1">No. Daftar (opsional)</label>
              <input type="text" name="no_daftar" value="{{ old('no_daftar', $pesanan->no_daftar) }}"
                     class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
            </div>
            <div>
              <label class="block font-semibold text-slate-600 mb-1">Jurusan / Kelas (opsional)</label>
              <input type="text" name="jurusan" value="{{ old('jurusan', $pesanan->jurusan) }}"
                     class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
            </div>
            <div>
              <label class="block font-semibold text-slate-600 mb-1">No. HP (opsional)</label>
              <input type="text" name="no_hp" value="{{ old('no_hp', $pesanan->no_hp) }}"
                     class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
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
                <tr id="cart-empty-row" class="hidden">
                  <td colspan="6" class="py-8 text-center text-slate-400">
                    Belum ada item dipilih. Klik <strong>+ Tambah</strong> di daftar sebelah kiri.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="p-5 bg-slate-50 border-t border-slate-100 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Tanggal Pemesanan <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_pesan" required value="{{ old('tanggal_pesan', $pesanan->tanggal_pesan->format('Y-m-d')) }}"
                       class="w-full px-3 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-teal-300">
              </div>
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full px-3 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-teal-300">
                  <option value="dipesan" {{ $pesanan->status === 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                  <option value="diproses" {{ $pesanan->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                  <option value="selesai" {{ $pesanan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
              </div>
              <div>
                <label class="block font-semibold text-slate-600 mb-1">Catatan (opsional)</label>
                <input type="text" name="catatan" value="{{ old('catatan', $pesanan->catatan) }}" placeholder="Catatan..."
                       class="w-full px-3 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-teal-300">
              </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-200">
              <div>
                <span class="text-xs text-slate-500 block">Total Harga Pemesanan</span>
                <span id="grand-total-display" class="text-2xl font-extrabold text-teal-700">Rp 0</span>
              </div>
              <button type="submit" id="btn-submit-order"
                      class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-sm font-bold rounded-xl shadow-sm transition">
                <i class="fas fa-save"></i> Simpan Perubahan
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </form>

</div>

@php
  $existingRows = $pesanan->items->map(function ($it) use ($items) {
    $master = $items->firstWhere('id', $it->seragam_item_id);
    return [
      'item' => [
        'id'            => $it->seragam_item_id,
        'nama'          => $it->nama_item,
        'harga_standar' => $master ? $master->harga_standar : $it->harga_satuan,
        'harga_jumbo'   => $master ? $master->harga_jumbo : ($it->varian === 'jumbo' ? $it->harga_satuan : null),
        'punya_ukuran'  => $master ? $master->punya_ukuran : !empty($it->ukuran),
        'wajib'         => $master ? $master->wajib : false,
      ],
      'ukuranList' => $master ? $master->daftar_ukuran : ($it->ukuran ? explode(',', \App\Models\SeragamItem::DEFAULT_UKURAN) : []),
      'selectedVarian' => $it->varian,
      'selectedUkuran' => $it->ukuran,
      'qty'            => $it->qty,
    ];
  })->values();
@endphp

<script>
let rowIndex = 0;

function formatRupiah(num) {
  return 'Rp ' + Number(num).toLocaleString('id-ID');
}

function addOrderItemFromBtn(btn) {
  const item = JSON.parse(btn.dataset.item);
  const ukuranList = JSON.parse(btn.dataset.ukuran);
  addOrderItem(item, ukuranList);
}

function addOrderItem(item, ukuranList, preset = null) {
  const tbody = document.getElementById('cart-tbody');
  const emptyRow = document.getElementById('cart-empty-row');
  if (emptyRow) emptyRow.classList.add('hidden');

  const idx = rowIndex++;
  const hasJumbo = item.harga_jumbo !== null && Number(item.harga_jumbo) > 0;
  const hasUkuran = Boolean(item.punya_ukuran) && Array.isArray(ukuranList) && ukuranList.length > 0;

  const selectedVarian = preset?.selectedVarian || 'standar';
  const selectedUkuran = preset?.selectedUkuran || (ukuranList[0] || '');
  const qty = preset?.qty || 1;
  const initialHarga = (hasJumbo && selectedVarian === 'jumbo') ? item.harga_jumbo : item.harga_standar;

  let varianHtml = '<span class="text-slate-400 text-xxs">Standar</span>';
  if (hasJumbo) {
    varianHtml = `
      <select name="items[${idx}][varian]" onchange="recalcRow(this)"
              class="varian-select px-2 py-1 border border-slate-200 rounded-lg bg-white text-xs font-semibold text-slate-700">
        <option value="standar" data-harga="${item.harga_standar}" ${selectedVarian === 'standar' ? 'selected' : ''}>Standar (${formatRupiah(item.harga_standar)})</option>
        <option value="jumbo" data-harga="${item.harga_jumbo}" ${selectedVarian === 'jumbo' ? 'selected' : ''}>Jumbo (${formatRupiah(item.harga_jumbo)})</option>
      </select>
    `;
  }

  let ukuranHtml = '<span class="text-slate-300">-</span>';
  if (hasUkuran) {
    const opts = ukuranList.map(u => `<option value="${u}" ${selectedUkuran === u ? 'selected' : ''}>${u}</option>`).join('');
    ukuranHtml = `
      <select name="items[${idx}][ukuran]" required
              class="px-2 py-1 border border-teal-200 rounded-lg bg-teal-50/50 text-xs font-bold text-teal-800">
        ${opts}
      </select>
    `;
  }

  const tr = document.createElement('tr');
  tr.className = 'order-row';
  tr.dataset.hargaStandar = item.harga_standar;
  tr.innerHTML = `
    <td class="py-2.5 px-3">
      <input type="hidden" name="items[${idx}][seragam_item_id]" value="${item.id}">
      <span class="font-bold text-slate-800 block">${item.nama}</span>
      <span class="text-xxs text-slate-400 unit-price-label">${formatRupiah(initialHarga)}</span>
    </td>
    <td class="py-2.5 px-2">${varianHtml}</td>
    <td class="py-2.5 px-2">${ukuranHtml}</td>
    <td class="py-2.5 px-2 text-center">
      <input type="number" name="items[${idx}][qty]" value="${qty}" min="1" max="100" required
             oninput="recalcTotals()"
             class="qty-input w-14 px-2 py-1 text-center border border-slate-200 rounded-lg font-bold text-slate-800">
    </td>
    <td class="py-2.5 px-3 text-right font-bold text-teal-700 subtotal-cell">${formatRupiah(initialHarga * qty)}</td>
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
  document.getElementById('grand-total-display').textContent = formatRupiah(grandTotal);
}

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

  const existing = @json($existingRows);
  existing.forEach(row => {
    if (row.item && row.item.id) {
      addOrderItem(row.item, row.ukuranList, row);
    }
  });
});
</script>
@endsection


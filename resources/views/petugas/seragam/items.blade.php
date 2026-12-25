@extends('layouts.petugas')
@section('title', 'Pengaturan Point Item & Ukuran Seragam')
@section('subtitle', 'Kelola daftar barang, harga standar/jumbo, dan opsi ukuran untuk jenis item baju')

@section('content')
<div class="space-y-6">

  <div class="flex items-center justify-between">
    <a href="{{ route('petugas.seragam.dashboard') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
      <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
  </div>

  {{-- Form Tambah Item Baru --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
    <h2 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
      <i class="fas fa-plus-circle text-teal-600"></i> Tambah Point Item Seragam Baru
    </h2>
    <form method="POST" action="{{ route('petugas.seragam.items.store') }}" class="space-y-4">
      @csrf
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
          <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Barang / Item <span class="text-red-500">*</span></label>
          <input type="text" name="nama" required placeholder="Contoh: OLAH RAGA PENDEK 1 STEL"
                 class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori <span class="text-red-500">*</span></label>
          <select name="kategori" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300 bg-white">
            <option value="Kain / Bahan">Kain / Bahan</option>
            <option value="Baju / Seragam Jadi">Baju / Seragam Jadi</option>
            <option value="Bed / Atribut">Bed / Atribut</option>
            <option value="Ongkos Jahit">Ongkos Jahit</option>
            <option value="Perlengkapan">Perlengkapan</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Urutan Tampil</label>
          <input type="number" name="urutan" min="0" placeholder="Otomatis"
                 class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Harga Standar (Rp) <span class="text-red-500">*</span></label>
          <input type="number" name="harga_standar" required min="0" placeholder="150000"
                 class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Harga Jumbo (Rp) <span class="text-slate-400 font-normal">(opsional)</span></label>
          <input type="number" name="harga_jumbo" min="0" placeholder="Kosongkan jika 1 harga"
                 class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
        </div>
        <div>
          <label class="inline-flex items-center gap-2 cursor-pointer py-2">
            <input type="checkbox" name="punya_ukuran" value="1" id="add-punya-ukuran"
                   class="w-4 h-4 text-teal-600 rounded border-slate-300 focus:ring-teal-500"
                   onchange="document.getElementById('add-ukuran-wrap').classList.toggle('hidden', !this.checked)">
            <span class="text-xs font-semibold text-slate-700">Item Baju (Sesuaikan Ukuran)</span>
          </label>
        </div>
        <div id="add-ukuran-wrap" class="hidden">
          <label class="block text-xs font-semibold text-slate-600 mb-1">Pilihan Ukuran (pisahkan koma)</label>
          <input type="text" name="pilihan_ukuran" value="{{ \App\Models\SeragamItem::DEFAULT_UKURAN }}"
                 class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Sifat Pembelian</label>
          <select name="wajib" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-300 bg-white">
            <option value="0">Tidak Wajib (Opsional)</option>
            <option value="1">Wajib Dibeli (Otomatis Terpilih)</option>
          </select>
        </div>
      </div>

      <div>
        <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl transition">
          <i class="fas fa-plus"></i> Tambah Point Item
        </button>
      </div>
    </form>
  </div>

  {{-- Daftar Point Item --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
      <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
        <i class="fas fa-list-ol text-teal-600"></i> Daftar Point Item Seragam ({{ $items->count() }} item)
      </h3>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase tracking-wider font-bold text-xxs">
            <th class="py-3 px-4 w-12">No</th>
            <th class="py-3 px-4">Nama Barang</th>
            <th class="py-3 px-4">Kategori</th>
            <th class="py-3 px-4 text-right">Harga Standar</th>
            <th class="py-3 px-4 text-right">Harga Jumbo</th>
            <th class="py-3 px-4">Ukuran (Item Baju)</th>
            <th class="py-3 px-4 text-center">Pembelian</th>
            <th class="py-3 px-4 text-center">Status</th>
            <th class="py-3 px-4 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($items as $item)
          <tr class="hover:bg-slate-50/50 transition {{ !$item->aktif ? 'opacity-50' : '' }}">
            <td class="py-3 px-4 text-slate-400 font-mono">{{ $item->urutan }}</td>
            <td class="py-3 px-4 font-bold text-slate-800">{{ $item->nama }}</td>
            <td class="py-3 px-4">
              <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xxs font-semibold">{{ $item->kategori }}</span>
            </td>
            <td class="py-3 px-4 text-right font-semibold text-slate-700">Rp {{ number_format($item->harga_standar, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-right font-semibold text-indigo-600">
              {{ $item->harga_jumbo ? 'Rp ' . number_format($item->harga_jumbo, 0, ',', '.') : '-' }}
            </td>
            <td class="py-3 px-4">
              @if($item->punya_ukuran)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-teal-50 text-teal-700 border border-teal-100 text-xxs font-bold">
                  <i class="fas fa-ruler"></i> {{ implode(', ', $item->daftar_ukuran) }}
                </span>
              @else
                <span class="text-slate-300">-</span>
              @endif
            </td>
            <td class="py-3 px-4 text-center">
              @if($item->wajib)
                <span class="px-2.5 py-1 rounded-full text-xxs font-bold bg-rose-100 text-rose-700">Wajib</span>
              @else
                <span class="px-2.5 py-1 rounded-full text-xxs font-bold bg-slate-100 text-slate-500">Opsional</span>
              @endif
            </td>
            <td class="py-3 px-4 text-center">
              <form method="POST" action="{{ route('petugas.seragam.items.toggle', $item->id) }}">
                @csrf
                <button type="submit"
                        class="px-2.5 py-1 rounded-full text-xxs font-bold transition {{ $item->aktif ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                  {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                </button>
              </form>
            </td>
            <td class="py-3 px-4 text-center">
              <div class="inline-flex items-center gap-1">
                <button type="button" onclick="toggleEditItem({{ $item->id }})"
                        class="px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg font-semibold transition">
                  <i class="fas fa-edit"></i> Edit
                </button>
                <form method="POST" action="{{ route('petugas.seragam.items.destroy', $item->id) }}"
                      onsubmit="return confirm('Hapus item {{ $item->nama }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg font-semibold transition">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          {{-- Inline Edit Row --}}
          <tr id="edit-item-{{ $item->id }}" class="hidden bg-slate-50">
            <td colspan="9" class="p-4">
              <form method="POST" action="{{ route('petugas.seragam.items.update', $item->id) }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                @csrf @method('PUT')
                <div class="md:col-span-2">
                  <label class="block text-xxs font-bold text-slate-500 mb-1">Nama Barang</label>
                  <input type="text" name="nama" value="{{ $item->nama }}" required
                         class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg bg-white">
                </div>
                <div>
                  <label class="block text-xxs font-bold text-slate-500 mb-1">Kategori</label>
                  <select name="kategori" class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg bg-white">
                    @foreach(['Kain / Bahan', 'Baju / Seragam Jadi', 'Bed / Atribut', 'Ongkos Jahit', 'Perlengkapan', 'Lainnya'] as $kat)
                      <option value="{{ $kat }}" {{ $item->kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                  </select>
                </div>
                <div>
                  <label class="block text-xxs font-bold text-slate-500 mb-1">Harga Standar</label>
                  <input type="number" name="harga_standar" value="{{ $item->harga_standar }}" required min="0"
                         class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg bg-white">
                </div>
                <div>
                  <label class="block text-xxs font-bold text-slate-500 mb-1">Harga Jumbo</label>
                  <input type="number" name="harga_jumbo" value="{{ $item->harga_jumbo }}" min="0" placeholder="-"
                         class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg bg-white">
                </div>
                <div>
                  <label class="block text-xxs font-bold text-slate-500 mb-1">Urutan</label>
                  <input type="number" name="urutan" value="{{ $item->urutan }}" min="0"
                         class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg bg-white">
                </div>
                <div class="md:col-span-2 flex items-center gap-2">
                  <input type="checkbox" name="punya_ukuran" value="1" id="chk-uk-{{ $item->id }}" {{ $item->punya_ukuran ? 'checked' : '' }}
                         class="w-4 h-4 text-teal-600 rounded border-slate-300">
                  <label for="chk-uk-{{ $item->id }}" class="text-xs font-semibold text-slate-700">Item Baju (Sesuaikan Ukuran)</label>
                </div>
                <div class="md:col-span-2">
                  <label class="block text-xxs font-bold text-slate-500 mb-1">Pilihan Ukuran (pisah koma)</label>
                  <input type="text" name="pilihan_ukuran" value="{{ $item->pilihan_ukuran ?? \App\Models\SeragamItem::DEFAULT_UKURAN }}"
                         class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg bg-white">
                </div>
                <div>
                  <label class="block text-xxs font-bold text-slate-500 mb-1">Sifat Pembelian</label>
                  <select name="wajib" class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg bg-white">
                    <option value="0" {{ !$item->wajib ? 'selected' : '' }}>Tidak Wajib</option>
                    <option value="1" {{ $item->wajib ? 'selected' : '' }}>Wajib Dibeli</option>
                  </select>
                </div>
                <div class="flex gap-2 justify-end">
                  <button type="submit" class="px-4 py-1.5 bg-teal-600 text-white text-xs font-bold rounded-lg hover:bg-teal-700">
                    <i class="fas fa-save mr-1"></i> Simpan
                  </button>
                  <button type="button" onclick="toggleEditItem({{ $item->id }})" class="px-3 py-1.5 bg-slate-200 text-slate-700 text-xs font-bold rounded-lg">
                    Batal
                  </button>
                </div>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="py-10 text-center text-slate-400">Belum ada point item seragam.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

<script>
function toggleEditItem(id) {
  document.getElementById('edit-item-' + id).classList.toggle('hidden');
}
</script>
@endsection


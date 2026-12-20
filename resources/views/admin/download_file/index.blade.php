@extends('layouts.admin')
@section('title', 'Kelola Download File')
@section('subtitle', 'Unggah dan kelola dokumen yang dapat diunduh pada halaman Informasi -> Download')

@section('content')
<div class="space-y-6">

  @if(session('success'))
  <div class="p-3 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm flex items-center gap-2">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
  </div>
  @endif

  @if($errors->any())
  <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm space-y-1">
    <div class="font-bold flex items-center gap-2"><i class="fas fa-exclamation-circle"></i> Terjadi kesalahan:</div>
    <ul class="list-disc list-inside text-xs">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  {{-- Stats Strip --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-file-alt text-blue-600"></i>
      </div>
      <div>
        <div class="text-xxs font-bold text-slate-400 uppercase tracking-wider">Total File</div>
        <div class="text-2xl font-bold text-slate-800">{{ $totalFiles }}</div>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-check-circle text-emerald-600"></i>
      </div>
      <div>
        <div class="text-xxs font-bold text-slate-400 uppercase tracking-wider">File Aktif</div>
        <div class="text-2xl font-bold text-emerald-600">{{ $totalAktif }}</div>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-download text-primary"></i>
      </div>
      <div>
        <div class="text-xxs font-bold text-slate-400 uppercase tracking-wider">Total Unduhan</div>
        <div class="text-2xl font-bold text-primary">{{ $totalDownloads }}</div>
      </div>
    </div>
  </div>

  {{-- Filter & Action Bar --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.download-file.index') }}" class="flex flex-wrap items-center gap-2">
      <div class="relative">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau nama file..."
               class="pl-9 pr-4 py-2 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none w-60">
        <i class="fas fa-search absolute left-3 top-2.5 text-slate-400 text-xs"></i>
      </div>
      <select name="kategori" class="text-sm border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-600 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        <option value="">Semua Kategori</option>
        @foreach($kategoriList as $kat)
          <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
        @endforeach
      </select>
      <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">
        Filter
      </button>
      @if(request('search') || request('kategori'))
        <a href="{{ route('admin.download-file.index') }}" class="px-3 py-2 text-xs text-rose-500 hover:text-rose-700 font-semibold">
          Reset
        </a>
      @endif
    </form>

    <div class="flex items-center gap-2">
      <a href="{{ route('informasi.download.index') }}" target="_blank"
         class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
        <i class="fas fa-external-link-alt text-xs"></i> Lihat Halaman Publik
      </a>
      <button type="button" onclick="openAddModal()"
              class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-secondary text-white font-bold px-5 py-2.5 rounded-xl transition text-sm shadow-md shadow-orange-200">
        <i class="fas fa-upload"></i> Upload File
      </button>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between bg-slate-50">
      <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
        <i class="fas fa-folder-open text-primary"></i> Daftar File Download
      </h3>
      <span class="text-xs text-slate-400 bg-white border border-slate-200 px-3 py-1 rounded-full font-semibold">
        {{ $files->count() }} file
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
          <tr>
            <th class="px-5 py-3">#</th>
            <th class="px-5 py-3">Judul &amp; File</th>
            <th class="px-5 py-3">Kategori</th>
            <th class="px-5 py-3 text-center">Ukuran</th>
            <th class="px-5 py-3 text-center">Unduhan</th>
            <th class="px-5 py-3 text-center">Status</th>
            <th class="px-5 py-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($files as $i => $file)
          <tr class="hover:bg-slate-50/60 transition-colors {{ !$file->aktif ? 'opacity-60 bg-slate-50/40' : '' }}">
            <td class="px-5 py-4 text-slate-400 font-mono">{{ $i + 1 }}</td>
            <td class="px-5 py-4">
              <div class="font-bold text-slate-800">{{ $file->judul }}</div>
              <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-2">
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-xxs uppercase">{{ $file->file_ext ?: 'FILE' }}</span>
                <span class="truncate max-w-xs">{{ $file->file_name }}</span>
              </div>
              @if($file->deskripsi)
                <p class="text-xs text-slate-400 mt-1 line-clamp-1">{{ $file->deskripsi }}</p>
              @endif
            </td>
            <td class="px-5 py-4">
              @if($file->kategori)
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-50 text-primary border border-orange-100">
                  {{ $file->kategori }}
                </span>
              @else
                <span class="text-slate-400 text-xs">-</span>
              @endif
            </td>
            <td class="px-5 py-4 text-center text-xs font-medium text-slate-600">{{ $file->formatted_size }}</td>
            <td class="px-5 py-4 text-center">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs">
                <i class="fas fa-download text-xxs text-slate-400"></i> {{ $file->jumlah_download }}
              </span>
            </td>
            <td class="px-5 py-4 text-center">
              <form method="POST" action="{{ route('admin.download-file.toggle-aktif', $file->id) }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold transition {{ $file->aktif ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $file->aktif ? 'bg-emerald-500' : 'bg-slate-500' }}"></span>
                  {{ $file->aktif ? 'Aktif' : 'Non-aktif' }}
                </button>
              </form>
            </td>
            <td class="px-5 py-4 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <a href="{{ route('informasi.download.file', $file->id) }}"
                   class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-bold transition"
                   title="Unduh File">
                  <i class="fas fa-download"></i>
                </a>
                <button type="button"
                        onclick="openEditModal(this)"
                        data-id="{{ $file->id }}"
                        data-judul="{{ $file->judul }}"
                        data-kategori="{{ $file->kategori }}"
                        data-deskripsi="{{ $file->deskripsi }}"
                        data-filename="{{ $file->file_name }}"
                        data-aktif="{{ $file->aktif ? '1' : '0' }}"
                        class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-bold transition"
                        title="Edit">
                  <i class="fas fa-edit"></i>
                </button>
                <form method="POST" action="{{ route('admin.download-file.destroy', $file->id) }}"
                      onsubmit="return confirm('Yakin ingin menghapus file \"{{ $file->judul }}\"?')">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-bold transition"
                          title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="py-12 text-center text-slate-400">
              <i class="fas fa-folder-open text-3xl mb-2 block"></i>
              Belum ada file yang diunggah. Klik <strong>Upload File</strong> untuk menambahkan.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Upload File --}}
<div id="addModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-orange-50 to-amber-50 flex items-center justify-between">
      <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
        <i class="fas fa-upload text-primary"></i> Upload File Download Baru
      </h3>
      <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 p-1">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.download-file.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Judul File <span class="text-red-500">*</span></label>
        <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Kalender Akademik 2026/2027"
               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Akademik, SPMB, Kurikulum, Umum"
               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Deskripsi Singkat</label>
        <textarea name="deskripsi" rows="2" placeholder="Keterangan singkat mengenai isi file..."
                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">{{ old('deskripsi') }}</textarea>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Pilih File <span class="text-red-500">*</span></label>
        <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.jpg,.jpeg,.png"
               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-primary hover:file:bg-orange-100 cursor-pointer">
        <p class="text-xxs text-slate-400 mt-1">Maks. 20 MB (PDF, Word, Excel, PowerPoint, ZIP/RAR, JPG/PNG)</p>
      </div>
      <div>
        <label class="flex items-center gap-2 cursor-pointer select-none">
          <input type="checkbox" name="aktif" value="1" checked class="w-4 h-4 rounded accent-primary">
          <span class="text-sm font-medium text-slate-700">Tampilkan di halaman publik</span>
        </label>
      </div>
      <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeAddModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50">
          Batal
        </button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-primary hover:bg-secondary text-white text-sm font-bold shadow-md shadow-orange-200">
          <i class="fas fa-save mr-1"></i> Simpan &amp; Upload
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Edit File --}}
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-amber-50 to-orange-50 flex items-center justify-between">
      <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
        <i class="fas fa-edit text-amber-600"></i> Edit Data File Download
      </h3>
      <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 p-1">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="editForm" method="POST" action="" enctype="multipart/form-data" class="p-6 space-y-4">
      @csrf @method('PUT')
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Judul File <span class="text-red-500">*</span></label>
        <input type="text" id="edit_judul" name="judul" required
               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Kategori</label>
        <input type="text" id="edit_kategori" name="kategori"
               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Deskripsi Singkat</label>
        <textarea id="edit_deskripsi" name="deskripsi" rows="2"
                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm"></textarea>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Ganti File (Opsional)</label>
        <p class="text-xs text-slate-500 mb-1.5">File saat ini: <span id="edit_current_file" class="font-semibold text-slate-700"></span></p>
        <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.jpg,.jpeg,.png"
               class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer">
      </div>
      <div>
        <label class="flex items-center gap-2 cursor-pointer select-none">
          <input type="checkbox" id="edit_aktif" name="aktif" value="1" class="w-4 h-4 rounded accent-primary">
          <span class="text-sm font-medium text-slate-700">Tampilkan di halaman publik</span>
        </label>
      </div>
      <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50">
          Batal
        </button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-bold shadow-md">
          <i class="fas fa-save mr-1"></i> Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
  }
  function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
  }

  function openEditModal(btn) {
    const id = btn.dataset.id;
    document.getElementById('editForm').action = "{{ url('/admin/download-file') }}/" + id;
    document.getElementById('edit_judul').value = btn.dataset.judul;
    document.getElementById('edit_kategori').value = btn.dataset.kategori || '';
    document.getElementById('edit_deskripsi').value = btn.dataset.deskripsi || '';
    document.getElementById('edit_current_file').textContent = btn.dataset.filename;
    document.getElementById('edit_aktif').checked = btn.dataset.aktif === '1';
    document.getElementById('editModal').classList.remove('hidden');
  }
  function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
  }
</script>
@endsection


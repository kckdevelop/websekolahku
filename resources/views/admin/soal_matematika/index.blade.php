@extends('layouts.admin')
@section('title', 'Soal Uji Matematika Dasar')
@section('subtitle', 'Pengelolaan bank soal dan kunci jawaban Tes Matematika Dasar SPMB')

@section('content')
<div class="space-y-6">

  @if(session('success'))
  <div class="p-3 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm flex items-center gap-2">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
  </div>
  @endif

  @if($errors->any())
  <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm space-y-1">
    <div class="font-bold flex items-center gap-2"><i class="fas fa-exclamation-circle"></i> Terjadi kesalahan input:</div>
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
      <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-calculator text-indigo-600"></i>
      </div>
      <div>
        <div class="text-xxs font-bold text-slate-400 uppercase tracking-wider">Total Soal</div>
        <div class="text-2xl font-bold text-slate-800">{{ $totalSoal }}</div>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-check-circle text-emerald-600"></i>
      </div>
      <div>
        <div class="text-xxs font-bold text-slate-400 uppercase tracking-wider">Soal Aktif</div>
        <div class="text-2xl font-bold text-emerald-600">{{ $totalAktif }}</div>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-eye-slash text-slate-500"></i>
      </div>
      <div>
        <div class="text-xxs font-bold text-slate-400 uppercase tracking-wider">Non-aktif</div>
        <div class="text-2xl font-bold text-slate-500">{{ $totalNonaktif }}</div>
      </div>
    </div>
  </div>

  {{-- Filter & Action Bar --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.soal-matematika.index') }}" class="flex flex-wrap items-center gap-2">
      <div class="relative">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pertanyaan..."
               class="pl-9 pr-4 py-2 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none w-60">
        <i class="fas fa-search absolute left-3 top-2.5 text-slate-400 text-xs"></i>
      </div>
      <select name="status" class="text-sm border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-600 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        <option value="">Semua Status</option>
        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Non-aktif</option>
      </select>
      <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">
        Filter
      </button>
      @if(request('search') || request('status'))
        <a href="{{ route('admin.soal-matematika.index') }}" class="px-3 py-2 text-xs text-rose-500 hover:text-rose-700 font-semibold">
          Reset
        </a>
      @endif
    </form>

    <button type="button" onclick="openAddModal()"
            class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-secondary text-white font-bold px-5 py-2.5 rounded-xl transition text-sm shadow-md shadow-orange-200">
      <i class="fas fa-plus"></i> Tambah Soal
    </button>
  </div>

  {{-- Table Card --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between bg-slate-50">
      <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
        <i class="fas fa-list-ol text-primary"></i> Daftar Soal Tes Matematika Dasar
      </h3>
      <span class="text-xs text-slate-400 bg-white border border-slate-200 px-3 py-1 rounded-full font-semibold">
        {{ $soalList->count() }} soal ditampilkan
      </span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
          <tr>
            <th class="px-5 py-3 w-16 text-center">Urutan</th>
            <th class="px-5 py-3">Pertanyaan &amp; Pilihan Jawaban</th>
            <th class="px-5 py-3 w-24 text-center">Kunci</th>
            <th class="px-5 py-3 w-28 text-center">Status</th>
            <th class="px-5 py-3 w-32 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($soalList as $soal)
          <tr class="hover:bg-slate-50/60 transition-colors {{ !$soal->aktif ? 'opacity-60 bg-slate-50/40' : '' }}">
            <td class="px-5 py-4 text-center align-top">
              <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-xs border border-indigo-100">
                {{ $soal->urutan }}
              </span>
            </td>
            <td class="px-5 py-4 align-top">
              <p class="font-medium text-slate-800 leading-relaxed mb-2.5">{{ $soal->pertanyaan }}</p>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs">
                @foreach(['A' => $soal->opsi_a, 'B' => $soal->opsi_b, 'C' => $soal->opsi_c, 'D' => $soal->opsi_d] as $huruf => $teks)
                  <div class="px-2.5 py-1.5 rounded-lg border flex items-center gap-2 {{ $soal->kunci === $huruf ? 'bg-emerald-50 border-emerald-200 text-emerald-800 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                    <span class="font-bold">{{ $huruf }}.</span>
                    <span class="flex-1">{{ $teks }}</span>
                    @if($soal->kunci === $huruf)
                      <i class="fas fa-check-circle text-emerald-600 text-xs"></i>
                    @endif
                  </div>
                @endforeach
              </div>
            </td>
            <td class="px-5 py-4 text-center align-top">
              <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-extrabold text-xs">
                {{ $soal->kunci }}
              </span>
            </td>
            <td class="px-5 py-4 text-center align-top">
              <form method="POST" action="{{ route('admin.soal-matematika.toggle-aktif', $soal->id) }}">
                @csrf
                <button type="submit" title="Klik untuk ubah status"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold transition {{ $soal->aktif ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $soal->aktif ? 'bg-emerald-500' : 'bg-slate-500' }}"></span>
                  {{ $soal->aktif ? 'Aktif' : 'Non-aktif' }}
                </button>
              </form>
            </td>
            <td class="px-5 py-4 text-center align-top">
              <div class="flex items-center justify-center gap-1.5">
                <button type="button"
                        onclick="openEditModal(this)"
                        data-id="{{ $soal->id }}"
                        data-urutan="{{ $soal->urutan }}"
                        data-pertanyaan="{{ $soal->pertanyaan }}"
                        data-opsi-a="{{ $soal->opsi_a }}"
                        data-opsi-b="{{ $soal->opsi_b }}"
                        data-opsi-c="{{ $soal->opsi_c }}"
                        data-opsi-d="{{ $soal->opsi_d }}"
                        data-kunci="{{ $soal->kunci }}"
                        data-aktif="{{ $soal->aktif ? '1' : '0' }}"
                        class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-xs font-bold transition"
                        title="Edit Soal">
                  <i class="fas fa-edit"></i>
                </button>
                <form method="POST" action="{{ route('admin.soal-matematika.destroy', $soal->id) }}"
                      onsubmit="return confirm('Yakin ingin menghapus soal urutan {{ $soal->urutan }}?')">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-bold transition"
                          title="Hapus Soal">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="py-12 text-center text-slate-400">
              <i class="fas fa-inbox text-3xl mb-2 block"></i>
              Belum ada soal matematika dasar. Klik <strong>Tambah Soal</strong> untuk menambahkan.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Tambah Soal --}}
<div id="addModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-orange-50 to-amber-50 flex items-center justify-between">
      <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
        <i class="fas fa-plus-circle text-primary"></i> Tambah Soal Matematika Dasar
      </h3>
      <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 p-1">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.soal-matematika.store') }}" class="p-6 space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Urutan <span class="text-red-500">*</span></label>
          <input type="number" name="urutan" min="1" value="{{ old('urutan', $nextUrutan) }}" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Kunci Jawaban <span class="text-red-500">*</span></label>
          <select name="kunci" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm bg-white">
            @foreach(['A', 'B', 'C', 'D'] as $opt)
              <option value="{{ $opt }}" {{ old('kunci') === $opt ? 'selected' : '' }}>Opsi {{ $opt }}</option>
            @endforeach
          </select>
        </div>
        <div class="flex items-end pb-2">
          <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" name="aktif" value="1" checked class="w-4 h-4 rounded accent-primary">
            <span class="text-sm font-medium text-slate-700">Aktifkan Soal</span>
          </label>
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Pertanyaan <span class="text-red-500">*</span></label>
        <textarea name="pertanyaan" rows="3" required placeholder="Tulis soal matematika dasar di sini..."
                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">{{ old('pertanyaan') }}</textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Opsi A <span class="text-red-500">*</span></label>
          <input type="text" name="opsi_a" value="{{ old('opsi_a') }}" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Opsi B <span class="text-red-500">*</span></label>
          <input type="text" name="opsi_b" value="{{ old('opsi_b') }}" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Opsi C <span class="text-red-500">*</span></label>
          <input type="text" name="opsi_c" value="{{ old('opsi_c') }}" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Opsi D <span class="text-red-500">*</span></label>
          <input type="text" name="opsi_d" value="{{ old('opsi_d') }}" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
      </div>

      <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeAddModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50">
          Batal
        </button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-primary hover:bg-secondary text-white text-sm font-bold shadow-md shadow-orange-200">
          <i class="fas fa-save mr-1"></i> Simpan Soal
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Edit Soal --}}
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-amber-50 to-orange-50 flex items-center justify-between">
      <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
        <i class="fas fa-edit text-amber-600"></i> Edit Soal Matematika Dasar
      </h3>
      <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 p-1">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <form id="editForm" method="POST" action="" class="p-6 space-y-4">
      @csrf @method('PUT')
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Urutan <span class="text-red-500">*</span></label>
          <input type="number" id="edit_urutan" name="urutan" min="1" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Kunci Jawaban <span class="text-red-500">*</span></label>
          <select id="edit_kunci" name="kunci" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm bg-white">
            <option value="A">Opsi A</option>
            <option value="B">Opsi B</option>
            <option value="C">Opsi C</option>
            <option value="D">Opsi D</option>
          </select>
        </div>
        <div class="flex items-end pb-2">
          <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" id="edit_aktif" name="aktif" value="1" class="w-4 h-4 rounded accent-primary">
            <span class="text-sm font-medium text-slate-700">Aktifkan Soal</span>
          </label>
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Pertanyaan <span class="text-red-500">*</span></label>
        <textarea id="edit_pertanyaan" name="pertanyaan" rows="3" required
                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm"></textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Opsi A <span class="text-red-500">*</span></label>
          <input type="text" id="edit_opsi_a" name="opsi_a" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Opsi B <span class="text-red-500">*</span></label>
          <input type="text" id="edit_opsi_b" name="opsi_b" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Opsi C <span class="text-red-500">*</span></label>
          <input type="text" id="edit_opsi_c" name="opsi_c" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1 uppercase">Opsi D <span class="text-red-500">*</span></label>
          <input type="text" id="edit_opsi_d" name="opsi_d" required
                 class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none text-sm">
        </div>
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
    document.getElementById('editForm').action = "{{ url('/admin/soal-matematika') }}/" + id;
    document.getElementById('edit_urutan').value = btn.dataset.urutan;
    document.getElementById('edit_pertanyaan').value = btn.dataset.pertanyaan;
    document.getElementById('edit_opsi_a').value = btn.dataset.opsiA;
    document.getElementById('edit_opsi_b').value = btn.dataset.opsiB;
    document.getElementById('edit_opsi_c').value = btn.dataset.opsiC;
    document.getElementById('edit_opsi_d').value = btn.dataset.opsiD;
    document.getElementById('edit_kunci').value = btn.dataset.kunci;
    document.getElementById('edit_aktif').checked = btn.dataset.aktif === '1';
    document.getElementById('editModal').classList.remove('hidden');
  }
  function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
  }
</script>
@endsection


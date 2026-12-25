@extends('layouts.admin')
@section('title', 'Akun & Form Pendaftar')
@section('subtitle', 'Pantau pendaftar yang sudah membuat akun beserta data pengisian formulirnya')

@section('content')
<div class="space-y-6">

  {{-- Ringkasan Statistik --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3.5">
      <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-user-plus text-lg"></i>
      </div>
      <div>
        <p class="text-xs text-slate-400 font-medium">Total Akun</p>
        <p class="text-xl font-bold text-slate-800">{{ number_format($totalAkun) }}</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3.5">
      <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-check-circle text-lg"></i>
      </div>
      <div>
        <p class="text-xs text-slate-400 font-medium">WA Terverifikasi</p>
        <p class="text-xl font-bold text-slate-800">{{ number_format($totalVerified) }}</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3.5">
      <div class="w-11 h-11 rounded-xl bg-orange-50 text-primary flex items-center justify-center flex-shrink-0">
        <i class="fas fa-file-alt text-lg"></i>
      </div>
      <div>
        <p class="text-xs text-slate-400 font-medium">Sudah Isi Form</p>
        <p class="text-xl font-bold text-slate-800">{{ number_format($totalSudahForm) }}</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3.5">
      <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-hourglass-half text-lg"></i>
      </div>
      <div>
        <p class="text-xs text-slate-400 font-medium">Belum Isi Form</p>
        <p class="text-xl font-bold text-slate-800">{{ number_format($totalBelumForm) }}</p>
      </div>
    </div>
  </div>

  {{-- Filter & Search --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
    <form method="GET" action="{{ route('admin.akun-pendaftar.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
      <div class="flex flex-wrap items-center gap-2">
        <select name="form" onchange="this.form.submit()"
                class="text-sm border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary/30">
          <option value="semua" {{ $formStatus === 'semua' ? 'selected' : '' }}>Semua Status Form</option>
          <option value="sudah" {{ $formStatus === 'sudah' ? 'selected' : '' }}>Sudah Mengisi Form</option>
          <option value="belum" {{ $formStatus === 'belum' ? 'selected' : '' }}>Belum Mengisi Form</option>
        </select>

        <select name="verifikasi" onchange="this.form.submit()"
                class="text-sm border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary/30">
          <option value="semua" {{ $verifikasi === 'semua' ? 'selected' : '' }}>Semua Status WA</option>
          <option value="sudah" {{ $verifikasi === 'sudah' ? 'selected' : '' }}>WA Terverifikasi</option>
          <option value="belum" {{ $verifikasi === 'belum' ? 'selected' : '' }}>WA Belum Verifikasi</option>
        </select>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <div class="relative">
          <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
          <input type="text" name="search" value="{{ $search }}" placeholder="Cari No. WA, Nama, No. Daftar..."
                 class="pl-8 pr-4 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary w-64">
        </div>
        <button type="submit" class="px-4 py-2 bg-primary hover:bg-secondary text-white text-sm font-semibold rounded-xl transition-colors">
          Cari
        </button>

        <select name="per_page" onchange="this.form.submit()"
                class="text-sm border border-slate-200 rounded-xl px-3 py-2 bg-white text-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/30">
          @foreach([10, 25, 50, 100] as $pp)
            <option value="{{ $pp }}" {{ (int) request('per_page', 25) === $pp ? 'selected' : '' }}>{{ $pp }} data</option>
          @endforeach
        </select>

        @if($search !== '' || $verifikasi !== 'semua' || $formStatus !== 'semua' || request('per_page'))
          <a href="{{ route('admin.akun-pendaftar.index') }}"
             class="px-3 py-2 text-sm text-red-500 hover:text-red-700 font-medium" title="Reset Filter">
            <i class="fas fa-times"></i> Reset
          </a>
        @endif
      </div>
    </form>
  </div>

  {{-- Tabel Data Akun & Pengisian Form --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
      <h2 class="font-semibold text-slate-800">Daftar Akun Pendaftar</h2>
      <span class="text-sm text-slate-500">Menampilkan {{ $akuns->total() }} akun</span>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-slate-100 table-auto">
        <thead class="bg-slate-50">
          <tr class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide text-left">
            <th class="px-4 py-3 text-center w-12">No</th>
            <th class="px-4 py-3">No. WhatsApp Akun</th>
            <th class="px-4 py-3">Status WA</th>
            <th class="px-4 py-3">Tgl Buat Akun</th>
            <th class="px-4 py-3">Status Pengisian Form</th>
            <th class="px-4 py-3">No. Daftar</th>
            <th class="px-4 py-3">Nama Lengkap</th>
            <th class="px-4 py-3">Asal Sekolah</th>
            <th class="px-4 py-3">Jurusan (Pil 1)</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-slate-100 text-xs">
          @forelse($akuns as $index => $akun)
            @php $form = $akun->pendaftaran; @endphp
            <tr class="hover:bg-blue-50/30 transition-colors">
              <td class="px-4 py-3 text-center text-slate-400">{{ $akuns->firstItem() + $index }}</td>
              <td class="px-4 py-3 font-mono font-semibold text-slate-700 whitespace-nowrap">{{ $akun->no_wa }}</td>
              <td class="px-4 py-3 whitespace-nowrap">
                @if($akun->is_verified)
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">
                    <i class="fas fa-check-circle text-[10px]"></i> Terverifikasi
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700">
                    <i class="fas fa-clock text-[10px]"></i> Belum Verifikasi
                  </span>
                @endif
              </td>
              <td class="px-4 py-3 text-slate-500 whitespace-nowrap">
                {{ $akun->created_at ? $akun->created_at->format('d/m/Y H:i') : '-' }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap">
                @if($form)
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-700">
                    <i class="fas fa-file-signature text-[10px]"></i> Sudah Isi Form
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">
                    <i class="fas fa-minus-circle text-[10px]"></i> Belum Isi Form
                  </span>
                @endif
              </td>
              <td class="px-4 py-3 font-mono font-semibold text-slate-700 whitespace-nowrap">
                {{ $form?->no_daftar ?? '-' }}
              </td>
              <td class="px-4 py-3 font-medium text-slate-800 max-w-[180px] truncate" title="{{ $form?->nama_lengkap ?? '-' }}">
                {{ $form?->nama_lengkap ?? '-' }}
              </td>
              <td class="px-4 py-3 text-slate-500 max-w-[160px] truncate" title="{{ $form?->asal_sekolah ?? '-' }}">
                {{ $form?->asal_sekolah ?? '-' }}
              </td>
              <td class="px-4 py-3 whitespace-nowrap">
                @if($form?->pil1)
                  <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-semibold text-[11px]">{{ $form->pil1 }}</span>
                @else
                  <span class="text-slate-300">-</span>
                @endif
              </td>
              <td class="px-4 py-3 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('admin.akun-pendaftar.show', $akun->id) }}"
                     class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-primary hover:text-white text-slate-700 rounded-lg font-semibold transition-colors">
                    <i class="fas fa-eye"></i> Detail
                  </a>
                  <form action="{{ route('admin.akun-pendaftar.destroy', $akun->id) }}" method="POST"
                        onsubmit="return confirm('Hapus akun WA {{ $akun->no_wa }}? Siswa harus mendaftar ulang untuk membuat akun baru.');"
                        class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white rounded-lg font-semibold transition-colors">
                      <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="10" class="px-6 py-12 text-center text-slate-400">
                <i class="fas fa-users-slash text-3xl mb-2 block text-slate-300"></i>
                Tidak ada data akun pendaftar yang sesuai.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($akuns->hasPages())
      <div class="px-6 py-4 border-t border-slate-100">
        {{ $akuns->links() }}
      </div>
    @endif
  </div>

</div>
@endsection


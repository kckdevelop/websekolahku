@extends('layouts.admin')
@section('title', 'Detail Pesan')
@section('subtitle', 'Detail isi pesan masuk')

@section('content')
<div class="max-w-3xl space-y-6">
  
  {{-- Back Button --}}
  <div>
    <a href="{{ route('admin.pesan.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 transition">
      <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesan
    </a>
  </div>

  {{-- Message Detail Card --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    {{-- Card Header --}}
    <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="flex flex-wrap items-center gap-2 mb-2">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-orange-100 text-primary uppercase tracking-wider">
              {{ $pesan->subjek }}
            </span>
            @if($pesan->balasans->isNotEmpty())
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                <i class="fas fa-check-circle"></i> Sudah Dibalas ({{ $pesan->balasans->count() }})
              </span>
            @else
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                <i class="fas fa-clock"></i> Belum Dibalas
              </span>
            @endif
          </div>
          <h2 class="text-xl font-bold text-slate-800 leading-tight">
            {{ $pesan->subjek }}
          </h2>
          <p class="text-xs text-slate-400 mt-1">
            Diterima pada: {{ $pesan->created_at->translatedFormat('d F Y, H:i') }} ({{ $pesan->created_at->diffForHumans() }})
          </p>
        </div>
        <div>
          <form method="POST" action="{{ route('admin.pesan.destroy', $pesan) }}"
                onsubmit="return confirm('Hapus pesan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit"
              class="inline-flex items-center gap-2 text-sm text-red-650 hover:text-white bg-red-50 hover:bg-red-600 border border-red-200 px-4 py-2.5 rounded-xl transition">
              <i class="fas fa-trash"></i> Hapus Pesan
            </button>
          </form>
        </div>
      </div>
    </div>

    {{-- Sender Info --}}
    <div class="px-8 py-6 border-b border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Pengirim</h4>
        <p class="text-sm font-semibold text-slate-800">{{ $pesan->nama }}</p>
      </div>
      <div>
        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Alamat Email</h4>
        <a href="mailto:{{ $pesan->email }}" class="text-sm font-semibold text-primary hover:underline flex items-center gap-1.5">
          {{ $pesan->email }} <i class="fas fa-external-link-alt text-xxs"></i>
        </a>
      </div>
    </div>

    {{-- Message Body --}}
    <div class="px-8 py-8">
      <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Isi Pesan</h4>
      <div class="bg-slate-50 dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 text-slate-700 dark:text-slate-300 leading-relaxed text-sm whitespace-pre-line">
        {{ $pesan->pesan }}
      </div>
    </div>

    {{-- Reply History --}}
    <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/30 space-y-4">
      <div class="flex items-center justify-between">
        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Riwayat Balasan</h4>
        <span class="text-xs text-slate-400">{{ $pesan->balasans->count() }} balasan</span>
      </div>

      @forelse($pesan->balasans as $balasan)
        <div class="bg-orange-50/70 border border-orange-100 rounded-2xl p-5 space-y-2">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-primary text-white text-xs font-bold">
                <i class="fas fa-user-shield"></i>
              </span>
              <span class="text-sm font-semibold text-slate-800">{{ $balasan->user?->name ?? 'Admin' }}</span>
              <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-orange-100 text-primary">Admin</span>
            </div>
            <span class="text-xs text-slate-400">
              {{ $balasan->created_at->translatedFormat('d F Y, H:i') }} ({{ $balasan->created_at->diffForHumans() }})
            </span>
          </div>
          <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line pl-9">
            {{ $balasan->balasan }}
          </div>
        </div>
      @empty
        <div class="text-sm text-slate-400 italic bg-white border border-dashed border-slate-200 rounded-xl p-4 text-center">
          Belum ada balasan untuk pesan ini.
        </div>
      @endforelse
    </div>

    {{-- Direct Reply Form --}}
    <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/50">
      <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Balas Pesan Secara Langsung</h4>
      <form method="POST" action="{{ route('admin.pesan.reply', $pesan) }}" class="space-y-4">
        @csrf
        <div>
          <label for="balasan" class="block text-sm font-medium text-slate-700 mb-1.5">
            Pesan Balasan untuk <span class="font-semibold">{{ $pesan->nama }}</span> ({{ $pesan->email }})
          </label>
          <textarea
            id="balasan"
            name="balasan"
            rows="4"
            required
            placeholder="Tulis balasan Anda di sini..."
            class="w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition resize-y">{{ old('balasan') }}</textarea>
          @error('balasan')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <a href="mailto:{{ $pesan->email }}?subject=Balasan: {{ rawurlencode($pesan->subjek) }}"
             class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-primary transition">
            <i class="fas fa-external-link-alt"></i> Atau buka di aplikasi email
          </a>
          <button type="submit"
            class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-secondary text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition shadow-md shadow-primary/20">
            <i class="fas fa-paper-plane"></i> Kirim Balasan
          </button>
        </div>
      </form>
    </div>

  </div>

</div>
@endsection

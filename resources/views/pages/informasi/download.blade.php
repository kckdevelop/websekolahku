@extends('layouts.app')
@section('title', 'Download File - ' . $schoolSetting->nama_sekolah)

@section('content')
  <!-- Hero Section -->
  <section class="relative h-[32vh] overflow-hidden flex items-center justify-center bg-slate-900">
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent z-10"></div>
    <img src="https://picsum.photos/seed/download-hero/1920/600" alt="Download Dokumen {{ $schoolSetting->nama_sekolah }}" class="absolute inset-0 w-full h-full object-cover opacity-70">
    <div class="relative text-center text-white px-4 z-20 max-w-4xl">
      <h1 class="text-3xl md:text-5xl font-bold mb-2 tracking-tight">Pusat Download</h1>
      <p class="text-sm md:text-lg text-orange-200 font-medium">Unduh dokumen resmi, panduan, formulir, dan berkas informasi sekolah</p>
    </div>
  </section>

  <!-- Main Content -->
  <section class="py-14 bg-slate-50 dark:bg-slate-900 min-h-[65vh]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

      <!-- Search & Filter Bar -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 p-4">
        <form method="GET" action="{{ route('informasi.download.index') }}" class="flex flex-col sm:flex-row gap-3">
          <div class="relative flex-1">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama dokumen atau deskripsi..."
                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
            <i class="fas fa-search absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
          </div>

          <select name="kategori" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
            <option value="">Semua Kategori</option>
            @foreach($kategoriList as $kat)
              <option value="{{ $kat }}" {{ $kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
          </select>

          <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-secondary text-white font-bold rounded-xl text-sm transition shadow-md shadow-primary/20">
            Cari File
          </button>

          @if($search || $kategori)
            <a href="{{ route('informasi.download.index') }}" class="px-4 py-2.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl text-sm font-semibold hover:bg-slate-200 dark:hover:bg-slate-600 transition text-center">
              Reset
            </a>
          @endif
        </form>
      </div>

      <!-- Files List -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($files as $file)
          @php
            $ext = strtolower($file->file_ext ?? '');
            $iconMap = [
              'pdf'  => ['icon' => 'fa-file-pdf', 'bg' => 'bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border-rose-100 dark:border-rose-900'],
              'doc'  => ['icon' => 'fa-file-word', 'bg' => 'bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-900'],
              'docx' => ['icon' => 'fa-file-word', 'bg' => 'bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-900'],
              'xls'  => ['icon' => 'fa-file-excel', 'bg' => 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-900'],
              'xlsx' => ['icon' => 'fa-file-excel', 'bg' => 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-900'],
              'ppt'  => ['icon' => 'fa-file-powerpoint', 'bg' => 'bg-orange-50 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 border-orange-100 dark:border-orange-900'],
              'pptx' => ['icon' => 'fa-file-powerpoint', 'bg' => 'bg-orange-50 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 border-orange-100 dark:border-orange-900'],
              'zip'  => ['icon' => 'fa-file-archive', 'bg' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border-amber-100 dark:border-amber-900'],
              'rar'  => ['icon' => 'fa-file-archive', 'bg' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border-amber-100 dark:border-amber-900'],
            ];
            $style = $iconMap[$ext] ?? ['icon' => 'fa-file-alt', 'bg' => 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-600'];
          @endphp
          <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-5 flex items-start gap-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl border flex items-center justify-center flex-shrink-0 text-xl {{ $style['bg'] }}">
              <i class="fas {{ $style['icon'] }}"></i>
            </div>

            <div class="flex-1 min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                @if($file->kategori)
                  <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-orange-50 dark:bg-orange-950/50 text-primary border border-orange-100 dark:border-orange-900">
                    {{ $file->kategori }}
                  </span>
                @endif
                <span class="text-xs font-mono uppercase text-slate-400">{{ $file->file_ext ?: 'FILE' }}</span>
                <span class="text-xs text-slate-400">&bull; {{ $file->formatted_size }}</span>
              </div>

              <h3 class="font-bold text-slate-800 dark:text-white text-base leading-snug">
                {{ $file->judul }}
              </h3>

              @if($file->deskripsi)
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                  {{ $file->deskripsi }}
                </p>
              @endif

              <div class="mt-4 flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700">
                <span class="text-xs text-slate-400 flex items-center gap-3">
                  <span><i class="far fa-calendar-alt mr-1"></i>{{ $file->created_at->translatedFormat('d M Y') }}</span>
                  <span><i class="fas fa-download mr-1"></i>{{ $file->jumlah_download }}x diunduh</span>
                </span>

                <a href="{{ route('informasi.download.file', $file->id) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary hover:bg-secondary text-white text-xs font-bold transition shadow-sm shadow-primary/20">
                  <i class="fas fa-cloud-download-alt"></i> Download
                </a>
              </div>
            </div>
          </div>
        @empty
          <div class="md:col-span-2 text-center py-16 bg-white dark:bg-slate-800 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 text-slate-400">
            <i class="fas fa-folder-open text-4xl mb-3 block"></i>
            <p class="text-sm font-medium">Belum ada file yang tersedia untuk diunduh.</p>
          </div>
        @endforelse
      </div>

      @if($files->hasPages())
        <div class="pt-4">
          {{ $files->links() }}
        </div>
      @endif

    </div>
  </section>
@endsection


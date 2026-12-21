@extends('layouts.admin')
@section('title', 'Backup & Restore Database')
@section('subtitle', 'Kelola cadangan (backup) dan pemulihan (restore) database aplikasi')

@section('content')
<div class="space-y-6">

  {{-- Info Database --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl flex-shrink-0">
        <i class="fas fa-database"></i>
      </div>
      <div>
        <h2 class="text-base font-bold text-slate-800">Database Aktif: <span class="font-mono text-indigo-600">{{ $dbName }}</span></h2>
        <p class="text-xs text-slate-500 mt-0.5">Driver: <span class="uppercase font-semibold">{{ $driver }}</span> • Simpan file backup secara berkala sebelum melakukan perubahan besar.</p>
      </div>
    </div>

    <div class="flex flex-wrap gap-2">
      <form method="POST" action="{{ route('admin.database.backup') }}">
        @csrf
        <input type="hidden" name="action" value="save">
        <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
          <i class="fas fa-save"></i> Backup ke Server
        </button>
      </form>
      <form method="POST" action="{{ route('admin.database.backup') }}">
        @csrf
        <input type="hidden" name="action" value="download">
        <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
          <i class="fas fa-download"></i> Backup &amp; Download (.sql)
        </button>
      </form>
    </div>
  </div>

  {{-- Restore dari Upload File --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
    <h3 class="text-sm font-bold text-slate-800 mb-2 flex items-center gap-2">
      <i class="fas fa-upload text-amber-500"></i> Restore Database dari File SQL
    </h3>
    <p class="text-xs text-slate-500 mb-4">
      Unggah file <code class="px-1.5 py-0.5 bg-slate-100 rounded">.sql</code> hasil backup untuk memulihkan database.
      <strong class="text-rose-600">Perhatian:</strong> Proses restore akan menimpa tabel dan data yang ada saat ini.
    </p>

    <form method="POST" action="{{ route('admin.database.restore') }}" enctype="multipart/form-data"
          onsubmit="return confirm('PERINGATAN: Restore akan menimpa data database saat ini. Pastikan Anda sudah membuat backup terlebih dahulu. Lanjutkan?')"
          class="flex flex-col sm:flex-row sm:items-center gap-3">
      @csrf
      <input type="file" name="sql_file" accept=".sql,.txt" required
             class="block w-full sm:w-auto text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 border border-slate-200 rounded-xl p-1.5">
      <button type="submit"
              class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
        <i class="fas fa-history"></i> Restore Database
      </button>
    </form>
  </div>

  {{-- Daftar Backup Tersimpan di Server --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
      <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
        <i class="fas fa-archive text-indigo-600"></i> Riwayat File Backup di Server ({{ $files->count() }})
      </h3>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xxs font-bold">
            <th class="py-3 px-5">No</th>
            <th class="py-3 px-5">Nama File</th>
            <th class="py-3 px-5">Ukuran</th>
            <th class="py-3 px-5">Tanggal Dibuat</th>
            <th class="py-3 px-5 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($files as $idx => $file)
          <tr class="hover:bg-slate-50/50 transition">
            <td class="py-3.5 px-5 text-slate-400">{{ $idx + 1 }}</td>
            <td class="py-3.5 px-5 font-mono font-bold text-slate-800">{{ $file['name'] }}</td>
            <td class="py-3.5 px-5 text-slate-600">{{ number_format($file['size'] / 1024, 1) }} KB</td>
            <td class="py-3.5 px-5 text-slate-600">{{ date('d/m/Y H:i:s', $file['last_modified']) }}</td>
            <td class="py-3.5 px-5 text-center">
              <div class="inline-flex items-center gap-1.5">
                <a href="{{ route('admin.database.download', $file['name']) }}"
                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg font-bold transition">
                  <i class="fas fa-download"></i> Download
                </a>
                <form method="POST" action="{{ route('admin.database.restore-file', $file['name']) }}"
                      onsubmit="return confirm('Restore database menggunakan file {{ $file['name'] }}? Data saat ini akan ditimpa.')">
                  @csrf
                  <button type="submit"
                          class="inline-flex items-center gap-1 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg font-bold transition">
                    <i class="fas fa-history"></i> Restore
                  </button>
                </form>
                <form method="POST" action="{{ route('admin.database.destroy', $file['name']) }}"
                      onsubmit="return confirm('Hapus file backup {{ $file['name'] }}?')">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg font-bold transition">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="py-10 text-center text-slate-400">
              Belum ada file backup tersimpan di server. Klik <strong>Backup ke Server</strong> atau <strong>Backup &amp; Download</strong> di atas.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection


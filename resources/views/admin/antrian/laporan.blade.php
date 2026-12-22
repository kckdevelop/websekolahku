@extends('layouts.admin')
@section('title', 'Laporan Antrian')
@section('subtitle', 'Riwayat pemanggilan dan pemrosesan nomor antrian')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 mb-6">
  <form method="GET" action="{{ route('admin.antrian.laporan') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Awal</label>
      <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}"
        class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Akhir</label>
      <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
        class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Unit Layanan</label>
      <select name="unit_id" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl">
        <option value="">Semua Unit</option>
        @foreach($units as $u)
          <option value="{{ $u->id }}" {{ request('unit_id') == $u->id ? 'selected' : '' }}>{{ $u->unit }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Loket</label>
      <select name="loket_id" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl">
        <option value="">Semua Loket</option>
        @foreach($lokets as $l)
          <option value="{{ $l->id }}" {{ request('loket_id') == $l->id ? 'selected' : '' }}>{{ $l->nama_loket }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
      <select name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl">
        <option value="">Semua Status</option>
        <option value="done" {{ request('status') === 'done' ? 'selected' : '' }}>Selesai (Done)</option>
        <option value="skipped" {{ request('status') === 'skipped' ? 'selected' : '' }}>Dilewati</option>
      </select>
    </div>
    <div class="flex gap-2">
      <button type="submit" class="flex-1 px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl transition">
        Filter
      </button>
      <a href="{{ route('admin.antrian.laporan.export', request()->query()) }}"
        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition" title="Export CSV">
        <i class="fas fa-file-csv"></i>
      </a>
    </div>
  </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
  <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
    <h3 class="text-sm font-bold text-slate-800">Log Pemanggilan Antrian</h3>
    <a href="{{ route('admin.antrian.index') }}" class="text-xs font-semibold text-orange-600 hover:underline">
      <i class="fas fa-arrow-left mr-1"></i> Kembali ke Kelola Antrian
    </a>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
        <tr>
          <th class="px-5 py-3">No</th>
          <th class="px-5 py-3">Nomor Antrian</th>
          <th class="px-5 py-3">Unit</th>
          <th class="px-5 py-3">Loket</th>
          <th class="px-5 py-3">Dipanggil</th>
          <th class="px-5 py-3">Diproses</th>
          <th class="px-5 py-3">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($logs as $log)
          <tr class="hover:bg-slate-50">
            <td class="px-5 py-3 text-slate-500">{{ $logs->firstItem() + $loop->index }}</td>
            <td class="px-5 py-3 font-bold text-slate-800">{{ $log->nomor_antrian }}</td>
            <td class="px-5 py-3 text-slate-600">{{ $log->unit?->unit ?? '-' }}</td>
            <td class="px-5 py-3 text-slate-600">{{ $log->loket?->nama_loket ?? '-' }}</td>
            <td class="px-5 py-3 text-slate-500 text-xs">{{ $log->dipanggil_at?->format('d/m/Y H:i:s') ?? '-' }}</td>
            <td class="px-5 py-3 text-slate-500 text-xs">{{ $log->diproses_at?->format('d/m/Y H:i:s') ?? '-' }}</td>
            <td class="px-5 py-3">
              <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $log->status === 'done' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                {{ strtoupper($log->status) }}
              </span>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="px-5 py-8 text-center text-slate-400">Tidak ada data log antrian pada periode ini.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($logs->hasPages())
    <div class="p-4 border-t border-slate-100">
      {{ $logs->links() }}
    </div>
  @endif
</div>
@endsection


@if(isset($antrianPerUnit) && $antrianPerUnit->isNotEmpty())
  @foreach($antrianPerUnit as $unitId => $antrianList)
    @php $item = $antrianList->first(); @endphp
    <div class="bg-slate-50 rounded-xl p-3 border-l-4 border-indigo-500 flex justify-between items-center">
      <div>
        <p class="font-bold text-slate-800 text-sm">{{ $item->unit?->unit ?? '-' }}</p>
        <p class="text-slate-500 text-xs">{{ $item->loket?->nama_loket ?? '-' }}</p>
      </div>
      <div class="text-right">
        <p class="text-2xl font-extrabold text-indigo-700">{{ $item->nomor_antrian }}</p>
        <p class="text-slate-400 text-xs">{{ $item->dipanggil_at?->format('H:i') ?? '-' }}</p>
      </div>
    </div>
  @endforeach
@else
  <p class="text-center text-slate-400 py-6 text-sm">
    <i class="fas fa-inbox mr-1"></i> Belum ada antrian aktif hari ini
  </p>
@endif


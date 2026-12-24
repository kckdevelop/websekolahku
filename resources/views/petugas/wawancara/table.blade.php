<div id="wawancara-table-container">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-slate-700">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xxs uppercase tracking-wider font-bold">
          <th class="py-3 px-5">#</th>
          <th class="py-3 px-5">No Daftar</th>
          <th class="py-3 px-5">Calon Siswa</th>
          <th class="py-3 px-5">Keagamaan</th>
          <th class="py-3 px-5">Kepribadian &amp; Catatan</th>
          <th class="py-3 px-5">Jurusan &amp; Status</th>
          <th class="py-3 px-5">Tagihan Awal</th>
          <th class="py-3 px-5">Pewawancara</th>
          <th class="py-3 px-5 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50 text-xs">
        @forelse($pendaftarans as $p)
        <tr class="hover:bg-slate-50/50 transition">
          <td class="py-4 px-5 text-slate-400">{{ $pendaftarans->firstItem() + $loop->index }}</td>
          <td class="py-4 px-5 font-mono font-bold text-blue-600 whitespace-nowrap">{{ $p->no_daftar }}</td>
          <td class="py-4 px-5">
            <span class="font-bold text-slate-800 block">{{ $p->nama_lengkap }}</span>
            <span class="text-slate-400 text-xxs block mt-0.5">
              {{ $p->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }} &bull; {{ $p->asal_sekolah ?? '-' }}
            </span>
          </td>
          <td class="py-4 px-5">
            <div class="space-y-0.5">
              <span class="block text-slate-700">
                <span class="text-slate-400">Al-Qur'an:</span>
                <span class="font-semibold">{{ $p->wawancara_baca_tulis_alquran ?? '-' }}</span>
              </span>
              <span class="block text-slate-700">
                <span class="text-slate-400">Sholat:</span>
                <span class="font-semibold">{{ $p->wawancara_solat_fardhu ?? '-' }}</span>
              </span>
            </div>
          </td>
          <td class="py-4 px-5 max-w-xs">
            <span class="font-semibold text-slate-800 block">{{ $p->wawancara_kepribadian ?? '-' }}</span>
            @if($p->wawancara_catatan)
              <span class="text-slate-400 text-xxs block mt-0.5 truncate" title="{{ $p->wawancara_catatan }}">
                {{ $p->wawancara_catatan }}
              </span>
            @endif
          </td>
          <td class="py-4 px-5">
            <span class="font-bold text-slate-800 block mb-1">{{ $p->diterima_di_jurusan ?? '-' }}</span>
            @if($p->status === 'diterima')
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-emerald-100 text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Diterima
              </span>
            @elseif($p->status === 'ditolak')
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-rose-100 text-rose-700">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Ditolak
              </span>
            @else
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-slate-100 text-slate-600">
                {{ ucfirst($p->status ?? '-') }}
              </span>
            @endif
          </td>
          <td class="py-4 px-5 whitespace-nowrap">
            <span class="font-bold text-slate-800 block">
              Rp {{ number_format((float) ($p->total_tagihan ?? 0), 0, ',', '.') }}
            </span>
            @if($p->status_yatim_piatu && $p->status_yatim_piatu !== 'normal')
              <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-xxs font-semibold bg-amber-50 text-amber-700 border border-amber-200 uppercase">
                {{ str_replace('_', ' ', $p->status_yatim_piatu) }}
              </span>
            @endif
          </td>
          <td class="py-4 px-5">
            <span class="font-semibold text-slate-800 block">
              {{ $p->petugasWawancara->nama ?? $p->wawancara_petugas ?? '-' }}
            </span>
            @if($p->wawancara_verified_at)
              <span class="text-slate-400 text-xxs block mt-0.5">
                {{ $p->wawancara_verified_at->translatedFormat('d M Y H:i') }}
              </span>
            @endif
          </td>
          <td class="py-4 px-5 text-center">
            <a href="{{ route('petugas.wawancara.show', $p->id) }}"
               class="inline-flex items-center gap-1 px-3 py-1.5 bg-purple-50 hover:bg-purple-100 text-purple-600 rounded-lg text-xs font-bold transition whitespace-nowrap">
              <i class="fas fa-edit"></i> Edit Hasil
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="py-12 text-center text-slate-400">
            <i class="fas fa-inbox text-3xl mb-2 block"></i>
            Belum ada data hasil input wawancara.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($pendaftarans->hasPages())
  <div class="px-5 py-4 border-t border-slate-100 pagination-container">
    {{ $pendaftarans->links() }}
  </div>
  @endif
</div>

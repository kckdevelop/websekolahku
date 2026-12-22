<div id="tes-table-container">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-slate-700">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xxs uppercase tracking-wider font-bold">
          <th class="py-3 px-5">#</th>
          <th class="py-3 px-5">No Daftar</th>
          <th class="py-3 px-5">Nama Calon Siswa</th>
          <th class="py-3 px-5">Asal Sekolah</th>
          <th class="py-3 px-5">Gaya Belajar</th>
          <th class="py-3 px-5">Minat / Cita-Cita</th>
          <th class="py-3 px-5 text-center">Matematika Dasar</th>
          <th class="py-3 px-5">Status Tes</th>
          <th class="py-3 px-5 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50 text-xs">
        @forelse($pendaftarans as $p)
        <tr class="hover:bg-slate-50/50 transition">
          <td class="py-4 px-5 text-slate-400">{{ $pendaftarans->firstItem() + $loop->index }}</td>
          <td class="py-4 px-5 font-mono font-bold text-blue-600">{{ $p->no_daftar }}</td>
          <td class="py-4 px-5">
            <span class="font-bold text-slate-800 block">{{ $p->nama_lengkap }}</span>
            <span class="text-slate-400 text-xxs block mt-0.5">{{ $p->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}</span>
          </td>
          <td class="py-4 px-5 text-slate-600">{{ $p->asal_sekolah ?? '-' }}</td>
          <td class="py-4 px-5">
            @if($p->gaya_belajar_verified_at)
              <span class="font-bold text-indigo-700 px-2.5 py-0.5 bg-indigo-50 rounded-lg text-xxs border border-indigo-100 uppercase">
                {{ $p->gaya_belajar_tipe }}
              </span>
            @else
              <span class="text-slate-400 italic">Belum tes</span>
            @endif
          </td>
          <td class="py-4 px-5">
            @if($p->gaya_belajar_minat_bakat)
              <span class="font-medium text-slate-700 truncate block max-w-xs">{{ $p->gaya_belajar_minat_bakat }}</span>
            @else
              <span class="text-slate-400 italic">-</span>
            @endif
          </td>
          <td class="py-4 px-5 text-center">
            @if($p->matematika_verified_at)
              @php
                $skor = (int) $p->matematika_skor;
                $badgeClass = $skor >= 70 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($skor >= 55 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-rose-50 text-rose-700 border-rose-200');
              @endphp
              <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-xs font-bold border {{ $badgeClass }}">
                {{ $skor }}
                @if(!is_null($p->matematika_benar) && !is_null($p->matematika_total))
                  <span class="font-normal text-xxs opacity-75">({{ $p->matematika_benar }}/{{ $p->matematika_total }})</span>
                @endif
              </span>
            @else
              <span class="text-slate-400 italic">Belum tes</span>
            @endif
          </td>
          <td class="py-4 px-5">
            @if($p->gaya_belajar_verified_at && $p->matematika_verified_at)
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xxs font-bold bg-emerald-100 text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Selesai Semua
              </span>
            @elseif($p->gaya_belajar_verified_at)
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xxs font-bold bg-blue-100 text-blue-700">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Baru Gaya Belajar
              </span>
            @else
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xxs font-bold bg-amber-100 text-amber-700">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span> Belum Tes
              </span>
            @endif
          </td>
          <td class="py-4 px-5 text-center">
            <a href="{{ route('petugas.tes.show', $p->id) }}"
               class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold transition">
              <i class="fas fa-edit"></i> Kelola Tes
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="py-12 text-center text-slate-400">
            <i class="fas fa-inbox text-3xl mb-2 block"></i>
            Tidak ada data pendaftar ditemukan.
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


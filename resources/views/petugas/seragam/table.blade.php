<div id="seragam-table-container">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-slate-700">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xxs uppercase tracking-wider font-bold">
          <th class="py-3 px-5">#</th>
          <th class="py-3 px-5">No Daftar</th>
          <th class="py-3 px-5">Nama Calon Siswa</th>
          <th class="py-3 px-5">Jurusan</th>
          <th class="py-3 px-5 text-center">Jml Order</th>
          <th class="py-3 px-5 text-right">Total Tagihan</th>
          <th class="py-3 px-5 text-right">Terbayar</th>
          <th class="py-3 px-5 text-right">Sisa</th>
          <th class="py-3 px-5 text-center">Status Bayar</th>
          <th class="py-3 px-5 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50 text-xs">
        @forelse($pendaftarans as $p)
        @php
          $jmlOrder = $p->pemesanan_seragams_count ?? 0;
          $totalOrder = (int) ($p->pemesanan_seragams_sum_total_harga ?? 0);
          $totalBayar = (int) ($p->pemesanan_seragams_sum_total_bayar ?? 0);
          $sisaBayar = max(0, $totalOrder - $totalBayar);
        @endphp
        <tr class="hover:bg-slate-50/50 transition">
          <td class="py-4 px-5 text-slate-400">{{ $pendaftarans->firstItem() + $loop->index }}</td>
          <td class="py-4 px-5 font-mono font-bold text-blue-600">{{ $p->no_daftar }}</td>
          <td class="py-4 px-5">
            <span class="font-bold text-slate-800 block">{{ $p->nama_lengkap }}</span>
            <span class="text-slate-400 text-xxs">{{ $p->asal_sekolah }}</span>
          </td>
          <td class="py-4 px-5">
            <span class="inline-flex items-center px-2 py-0.5 rounded text-xxs font-bold bg-purple-50 text-purple-700 border border-purple-100 uppercase">
              {{ $p->diterima_di_jurusan ?? $p->pilihan_jurusan_1 ?? '-' }}
            </span>
          </td>
          <td class="py-4 px-5 text-center font-semibold text-slate-700">
            {{ $jmlOrder > 0 ? $jmlOrder . 'x' : '-' }}
          </td>
          <td class="py-4 px-5 text-right font-bold {{ $totalOrder > 0 ? 'text-slate-800' : 'text-slate-300' }}">
            {{ $totalOrder > 0 ? 'Rp ' . number_format($totalOrder, 0, ',', '.') : '-' }}
          </td>
          <td class="py-4 px-5 text-right font-bold {{ $totalBayar > 0 ? 'text-emerald-600' : 'text-slate-300' }}">
            {{ $jmlOrder > 0 ? 'Rp ' . number_format($totalBayar, 0, ',', '.') : '-' }}
          </td>
          <td class="py-4 px-5 text-right font-bold {{ $sisaBayar > 0 ? 'text-rose-600' : 'text-slate-300' }}">
            {{ $jmlOrder > 0 ? 'Rp ' . number_format($sisaBayar, 0, ',', '.') : '-' }}
          </td>
          <td class="py-4 px-5 text-center">
            @if($jmlOrder <= 0)
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xxs font-bold bg-amber-100 text-amber-700">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Belum Pesan
              </span>
            @elseif($totalOrder > 0 && $totalBayar >= $totalOrder)
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xxs font-bold bg-emerald-100 text-emerald-700">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Lunas
              </span>
            @elseif($totalBayar > 0)
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xxs font-bold bg-blue-100 text-blue-700">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Cicilan
              </span>
            @else
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xxs font-bold bg-rose-100 text-rose-700">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Belum Bayar
              </span>
            @endif
          </td>
          <td class="py-4 px-5 text-center">
            <a href="{{ route('petugas.seragam.show', $p->id) }}"
               class="inline-flex items-center gap-1 px-3 py-1.5 bg-teal-50 hover:bg-teal-100 text-teal-700 rounded-lg text-xs font-bold transition">
              <i class="fas fa-tshirt"></i> {{ $jmlOrder > 0 ? 'Detail / Bayar' : 'Pesan Seragam' }}
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="py-10 text-center text-slate-400">Tidak ada data pendaftar ditemukan.</td>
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


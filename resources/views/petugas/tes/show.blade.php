@extends('layouts.petugas')
@section('title', 'Detail & Input Tes: ' . $pendaftaran->no_daftar)
@section('subtitle', 'Kelola hasil Tes Gaya Belajar (VARK) & Tes Matematika Dasar calon siswa')

@section('content')
<div class="space-y-6">

  <div class="flex items-center justify-between gap-3">
    <a href="{{ route('petugas.tes.dashboard') }}" class="text-slate-500 hover:text-slate-700 flex items-center gap-1.5 text-sm font-semibold">
      <i class="fas fa-arrow-left"></i> Kembali ke Dashboard Loket
    </a>
    @if($pendaftaran->gaya_belajar_verified_at || $pendaftaran->matematika_verified_at)
      <a href="{{ route('spmb.tes-gaya-belajar.hasil', $pendaftaran->id) }}" target="_blank"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
        <i class="fas fa-external-link-alt"></i> Lihat Halaman Hasil Siswa
      </a>
    @endif
  </div>

  @if($errors->any())
  <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-700 text-xs space-y-1">
    <p class="font-bold flex items-center gap-1.5"><i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan input:</p>
    <ul class="list-disc pl-5 space-y-0.5">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Profil & Ringkasan Hasil --}}
    <div class="space-y-6">
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-4">
        <div class="text-center pb-4 border-b border-slate-50">
          @if($pendaftaran->foto_siswa)
            <img src="{{ asset('storage/' . $pendaftaran->foto_siswa) }}" class="w-24 h-32 object-cover mx-auto rounded-xl border-4 border-slate-100 shadow-sm">
          @else
            <div class="w-24 h-32 bg-slate-100 mx-auto rounded-xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center">
              <i class="fas fa-user text-slate-300 text-3xl mb-1"></i>
              <span class="text-xxs text-slate-400">Belum difoto</span>
            </div>
          @endif
          <h3 class="font-bold text-slate-800 text-sm mt-3">{{ $pendaftaran->nama_lengkap }}</h3>
          <p class="text-slate-400 text-xxs font-mono mt-1">{{ $pendaftaran->no_daftar }}</p>
          <span class="inline-block mt-2 px-2.5 py-1 rounded-full text-xxs font-bold {{ $pendaftaran->gelombang ? 'bg-orange-100 text-orange-700' : 'bg-slate-100 text-slate-500' }}">
            {{ $pendaftaran->gelombang ?? 'Gelombang -' }}
          </span>
        </div>

        <div class="space-y-2.5 text-xs">
          <div>
            <span class="text-slate-400 block font-semibold uppercase text-xxs">Asal Sekolah</span>
            <span class="text-slate-800 font-bold mt-0.5 block">{{ $pendaftaran->asal_sekolah ?? '-' }}</span>
          </div>
          <div>
            <span class="text-slate-400 block font-semibold uppercase text-xxs">Pilihan Jurusan I</span>
            <span class="text-blue-700 font-bold mt-0.5 block">{{ $pendaftaran->pil1 ?? '-' }}</span>
          </div>
          <div>
            <span class="text-slate-400 block font-semibold uppercase text-xxs">Status Gaya Belajar</span>
            @if($pendaftaran->gaya_belajar_verified_at)
              <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-indigo-100 text-indigo-700 uppercase">
                {{ $pendaftaran->gaya_belajar_tipe }}
              </span>
              <span class="text-xxs text-slate-400 block mt-1">
                Oleh: {{ $pendaftaran->gaya_belajar_petugas ?? '-' }} ({{ $pendaftaran->gaya_belajar_verified_at->format('d/m/Y H:i') }})
              </span>
            @else
              <span class="text-amber-600 font-semibold italic mt-0.5 block">Belum dikerjakan</span>
            @endif
          </div>
          <div>
            <span class="text-slate-400 block font-semibold uppercase text-xxs">Status Matematika Dasar</span>
            @if($pendaftaran->matematika_verified_at)
              <span class="text-emerald-700 font-bold text-sm mt-0.5 block">
                Skor {{ $pendaftaran->matematika_skor }} / 100
                @if(!is_null($pendaftaran->matematika_benar) && !is_null($pendaftaran->matematika_total))
                  <span class="text-xs font-normal text-slate-500">({{ $pendaftaran->matematika_benar }}/{{ $pendaftaran->matematika_total }} benar)</span>
                @endif
              </span>
              <span class="text-xxs text-slate-400 block mt-0.5">
                Waktu: {{ $pendaftaran->matematika_verified_at->format('d/m/Y H:i') }}
              </span>
            @else
              <span class="text-amber-600 font-semibold italic mt-0.5 block">Belum dikerjakan</span>
            @endif
          </div>
        </div>
      </div>

      {{-- Reset Tes --}}
      @if($pendaftaran->gaya_belajar_verified_at || $pendaftaran->matematika_verified_at)
      <div class="bg-white rounded-2xl shadow-sm border border-rose-100 p-5 space-y-3">
        <h4 class="font-bold text-rose-700 text-xs uppercase tracking-wider flex items-center gap-1.5">
          <i class="fas fa-undo-alt"></i> Reset Hasil Tes (Ujian Ulang)
        </h4>
        <p class="text-xs text-slate-500">
          Gunakan tombol di bawah jika siswa perlu mengulang tes secara online.
        </p>
        <div class="flex flex-col gap-2">
          @if($pendaftaran->gaya_belajar_verified_at)
          <form method="POST" action="{{ route('petugas.tes.reset', $pendaftaran->id) }}" onsubmit="return confirm('Reset hasil Tes Gaya Belajar untuk {{ $pendaftaran->nama_lengkap }}?')">
            @csrf
            <input type="hidden" name="jenis" value="gaya_belajar">
            <button type="submit" class="w-full px-3 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-xl text-xs font-bold transition text-left flex items-center justify-between">
              <span>Reset Tes Gaya Belajar</span>
              <i class="fas fa-redo"></i>
            </button>
          </form>
          @endif
          @if($pendaftaran->matematika_verified_at)
          <form method="POST" action="{{ route('petugas.tes.reset', $pendaftaran->id) }}" onsubmit="return confirm('Reset hasil Tes Matematika Dasar untuk {{ $pendaftaran->nama_lengkap }}?')">
            @csrf
            <input type="hidden" name="jenis" value="matematika">
            <button type="submit" class="w-full px-3 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-xl text-xs font-bold transition text-left flex items-center justify-between">
              <span>Reset Tes Matematika Dasar</span>
              <i class="fas fa-redo"></i>
            </button>
          </form>
          @endif
          @if($pendaftaran->gaya_belajar_verified_at && $pendaftaran->matematika_verified_at)
          <form method="POST" action="{{ route('petugas.tes.reset', $pendaftaran->id) }}" onsubmit="return confirm('Reset KEDUA tes untuk {{ $pendaftaran->nama_lengkap }}?')">
            @csrf
            <input type="hidden" name="jenis" value="semua">
            <button type="submit" class="w-full px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-xs font-bold transition text-left flex items-center justify-between">
              <span>Reset Kedua Tes</span>
              <i class="fas fa-trash-restore"></i>
            </button>
          </form>
          @endif
        </div>
      </div>
      @endif
    </div>

    {{-- Form Input / Koreksi Tes --}}
    <div class="md:col-span-2 space-y-6">
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center gap-2">
          <i class="fas fa-brain text-indigo-600"></i>
          <h4 class="font-bold text-slate-800 text-sm">Input / Perbarui Hasil Tes Gaya Belajar &amp; Matematika Dasar</h4>
        </div>

        <form method="POST" action="{{ route('petugas.tes.update', $pendaftaran->id) }}" class="p-6 space-y-6">
          @csrf
          @method('PUT')

          {{-- Section 1: Tes Gaya Belajar --}}
          <div class="space-y-4">
            <h5 class="text-xs font-bold uppercase tracking-wider text-indigo-700 flex items-center gap-2 border-b border-slate-100 pb-2">
              <i class="fas fa-palette"></i> 1. Hasil Tes Gaya Belajar (VARK) &amp; Minat
            </h5>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tipe Gaya Belajar Dominan</label>
                <select name="gaya_belajar_tipe" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-200 bg-white">
                  <option value="">-- Pilih Tipe (Opsional jika belum tes) --</option>
                  <option value="visual" {{ old('gaya_belajar_tipe', $pendaftaran->gaya_belajar_tipe) === 'visual' ? 'selected' : '' }}>Visual (Belajar lewat gambar/penglihatan)</option>
                  <option value="auditori" {{ old('gaya_belajar_tipe', $pendaftaran->gaya_belajar_tipe) === 'auditori' ? 'selected' : '' }}>Auditori (Belajar lewat pendengaran/diskusi)</option>
                  <option value="kinestetik" {{ old('gaya_belajar_tipe', $pendaftaran->gaya_belajar_tipe) === 'kinestetik' ? 'selected' : '' }}>Kinestetik (Belajar lewat praktik/gerakan)</option>
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Minat Bakat / Cita-Cita</label>
                <input type="text" name="gaya_belajar_minat_bakat"
                       value="{{ old('gaya_belajar_minat_bakat', $pendaftaran->gaya_belajar_minat_bakat) }}"
                       placeholder="Contoh: Cita-cita: Programmer / Teknisi"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-200">
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan / Rincian Skor Gaya Belajar</label>
              <textarea name="gaya_belajar_catatan" rows="2"
                        placeholder="Contoh: Skor - Visual: 20, Auditori: 15, Kinestetik: 18"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('gaya_belajar_catatan', $pendaftaran->gaya_belajar_catatan) }}</textarea>
            </div>
          </div>

          {{-- Section 2: Tes Matematika Dasar --}}
          <div class="space-y-4">
            <h5 class="text-xs font-bold uppercase tracking-wider text-emerald-700 flex items-center gap-2 border-b border-slate-100 pb-2">
              <i class="fas fa-calculator"></i> 2. Hasil Tes Matematika Dasar
            </h5>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Jawaban Benar</label>
                <input type="number" id="input-benar" name="matematika_benar" min="0"
                       value="{{ old('matematika_benar', $pendaftaran->matematika_benar) }}"
                       placeholder="Misal: 16"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-200">
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Total Soal</label>
                <input type="number" id="input-total" name="matematika_total" min="1"
                       value="{{ old('matematika_total', $pendaftaran->matematika_total ?? ($defaultTotalSoal > 0 ? $defaultTotalSoal : '')) }}"
                       placeholder="Misal: 20"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-200">
              </div>

              <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Skor Akhir (0 - 100)</label>
                <input type="number" id="input-skor" name="matematika_skor" min="0" max="100"
                       value="{{ old('matematika_skor', $pendaftaran->matematika_skor) }}"
                       placeholder="Otomatis / manual"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-200">
              </div>
            </div>
            <p class="text-xxs text-slate-400">
              <i class="fas fa-info-circle"></i> Jika Jumlah Jawaban Benar dan Total Soal diisi, Skor Akhir akan terhitung otomatis (dapat disesuaikan jika perlu).
            </p>
          </div>

          <div class="pt-3 border-t border-slate-100 flex justify-end">
            <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition shadow-md shadow-indigo-600/20">
              <i class="fas fa-save"></i> Simpan Hasil Tes
            </button>
          </div>
        </form>
      </div>

      {{-- Rincian Alasan Memilih Jurusan & Pemantapan Minat --}}
      @if(!empty($pendaftaran->alasan_memilih_jurusan) || !empty($pendaftaran->pemantapan_minat))
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center gap-2">
          <i class="fas fa-compass text-purple-600"></i>
          <h4 class="font-bold text-slate-800 text-sm">Alasan Memilih Jurusan &amp; Pemantapan Minat</h4>
        </div>
        <div class="p-6 space-y-5 text-xs">
          @if(!empty($pendaftaran->alasan_memilih_jurusan))
          <div>
            <p class="font-bold text-slate-500 uppercase tracking-wider text-xxs mb-2">Alasan Memilih Jurusan</p>
            <div class="flex flex-wrap gap-2">
              @foreach($pendaftaran->alasan_memilih_jurusan as $alasan)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 text-sky-800 border border-sky-200 font-semibold">
                  <i class="fas fa-check text-sky-500 text-xxs"></i>
                  @if($alasan === 'Lainnya' && $pendaftaran->alasan_memilih_jurusan_lainnya)
                    Lainnya: {{ $pendaftaran->alasan_memilih_jurusan_lainnya }}
                  @else
                    {{ $alasan }}
                  @endif
                </span>
              @endforeach
            </div>
          </div>
          @endif

          @if(!empty($pendaftaran->pemantapan_minat))
          @php
            $pemantapanLabels = [
              1 => 'Saya tertarik mempelajari bidang jurusan ini',
              2 => 'Saya merasa memiliki kemampuan yang sesuai',
              3 => 'Saya bersedia mengikuti praktik sesuai jurusan',
              4 => 'Saya mengetahui gambaran pekerjaan dari jurusan ini',
              5 => 'Saya siap mengikuti pembelajaran sampai lulus',
            ];
          @endphp
          <div>
            <p class="font-bold text-slate-500 uppercase tracking-wider text-xxs mb-2">Pemantapan Minat (Skala 1–5)</p>
            <div class="divide-y divide-slate-100 border border-slate-100 rounded-xl overflow-hidden">
              @foreach($pemantapanLabels as $num => $label)
              <div class="flex items-center justify-between px-4 py-2.5 bg-white">
                <span class="text-slate-700 font-medium">{{ $num }}. {{ $label }}</span>
                <span class="px-2.5 py-0.5 rounded-lg bg-purple-100 text-purple-800 font-bold">
                  {{ $pendaftaran->pemantapan_minat[$num] ?? ($pendaftaran->pemantapan_minat[(string) $num] ?? '-') }} / 5
                </span>
              </div>
              @endforeach
            </div>
          </div>
          @endif
        </div>
      </div>
      @endif

      {{-- Rincian Jawaban Matematika Dasar (jika siswa mengerjakan online) --}}
      @if(!empty($soalDetail))
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
          <h4 class="font-bold text-slate-800 text-sm flex items-center gap-2">
            <i class="fas fa-list-ol text-emerald-600"></i> Rincian Jawaban Tes Matematika Dasar
          </h4>
          <span class="text-xs font-bold text-slate-500">
            {{ collect($soalDetail)->where('benar', true)->count() }} / {{ count($soalDetail) }} Benar
          </span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xxs uppercase font-bold">
                <th class="py-2.5 px-4 w-12">No</th>
                <th class="py-2.5 px-4">Pertanyaan</th>
                <th class="py-2.5 px-4 text-center w-24">Jawaban</th>
                <th class="py-2.5 px-4 text-center w-20">Kunci</th>
                <th class="py-2.5 px-4 text-center w-24">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              @foreach($soalDetail as $item)
              <tr class="hover:bg-slate-50/50">
                <td class="py-2.5 px-4 font-bold text-slate-500">{{ $item['nomor'] }}</td>
                <td class="py-2.5 px-4 text-slate-700">{{ $item['pertanyaan'] }}</td>
                <td class="py-2.5 px-4 text-center font-mono font-bold">{{ $item['jawaban'] }}</td>
                <td class="py-2.5 px-4 text-center font-mono font-bold text-slate-500">{{ $item['kunci'] }}</td>
                <td class="py-2.5 px-4 text-center">
                  @if($item['benar'])
                    <span class="inline-block px-2 py-0.5 rounded-full text-xxs font-bold bg-emerald-100 text-emerald-700">Benar</span>
                  @else
                    <span class="inline-block px-2 py-0.5 rounded-full text-xxs font-bold bg-rose-100 text-rose-700">Salah</span>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const inputBenar = document.getElementById('input-benar');
    const inputTotal = document.getElementById('input-total');
    const inputSkor  = document.getElementById('input-skor');

    function calcSkor() {
      const benar = parseFloat(inputBenar.value);
      const total = parseFloat(inputTotal.value);
      if (!isNaN(benar) && !isNaN(total) && total > 0 && benar >= 0) {
        const clamped = Math.min(benar, total);
        inputSkor.value = Math.round((clamped / total) * 100);
      }
    }

    inputBenar.addEventListener('input', calcSkor);
    inputTotal.addEventListener('input', calcSkor);
  });
</script>
@endpush


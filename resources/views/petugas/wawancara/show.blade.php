@extends('layouts.petugas')
@section('title', 'Wawancara & Tes: ' . $pendaftaran->no_daftar)
@section('subtitle', 'Uji keagamaan, kepribadian, gaya belajar, minat bakat, dan penetapan biaya calon siswa')

@section('content')
<div class="space-y-6">

  <div class="flex items-center gap-3 mb-4">
    <a href="{{ route('petugas.wawancara.dashboard') }}" class="text-slate-500 hover:text-slate-700 flex items-center gap-1 text-sm font-semibold">
      <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Detail Siswa --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 space-y-4">
      <div class="text-center pb-4 border-b border-slate-50">
        @if($pendaftaran->foto_siswa)
          <img src="{{ asset('storage/' . $pendaftaran->foto_siswa) }}" class="w-28 h-36 object-cover mx-auto rounded-xl border-4 border-slate-100 shadow-sm">
        @else
          <div class="w-28 h-36 bg-slate-100 mx-auto rounded-xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center">
            <i class="fas fa-user text-slate-300 text-3xl mb-1"></i>
            <span class="text-xxs text-slate-400">Belum difoto</span>
          </div>
        @endif
        <h3 class="font-bold text-slate-800 text-sm mt-3">{{ $pendaftaran->nama_lengkap }}</h3>
        <p class="text-slate-400 text-xxs font-mono mt-1">{{ $pendaftaran->no_daftar }}</p>
        <span class="inline-block mt-2 px-2.5 py-1 rounded-full text-xxs font-bold
          {{ $pendaftaran->gelombang ? 'bg-orange-100 text-orange-700' : 'bg-slate-100 text-slate-500' }}">
          {{ $pendaftaran->gelombang ?? 'Gelombang -' }}
        </span>
      </div>

      <div class="space-y-2.5 text-xs">
        <div>
          <span class="text-slate-400 block font-semibold uppercase text-xxs">Asal Sekolah</span>
          <span class="text-slate-800 font-bold mt-0.5 block">{{ $pendaftaran->asal_sekolah }}</span>
        </div>
        <div>
          <span class="text-slate-400 block font-semibold uppercase text-xxs">Jenis Kelamin</span>
          <span class="text-slate-800 font-bold mt-0.5 block">{{ $pendaftaran->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}</span>
        </div>
        <div>
          <span class="text-slate-400 block font-semibold uppercase text-xxs">Status Pendaftaran</span>
          @if($pendaftaran->status === 'diterima')
            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-emerald-100 text-emerald-700">DITERIMA</span>
          @elseif($pendaftaran->status === 'ditolak')
            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-rose-100 text-rose-700">DITOLAK</span>
          @elseif($pendaftaran->status === 'verifikasi')
            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-blue-100 text-blue-700">DIVERIFIKASI</span>
          @else
            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-slate-100 text-slate-500 uppercase">{{ $pendaftaran->status }}</span>
          @endif
        </div>
        <div>
          <span class="text-slate-400 block font-semibold uppercase text-xxs">Pilihan Jurusan I</span>
          <span class="text-blue-700 font-bold mt-0.5 block">{{ $pendaftaran->pil1 }}</span>
        </div>
        <div>
          <span class="text-slate-400 block font-semibold uppercase text-xxs">Hasil Uji Matematika Dasar</span>
          @if($pendaftaran->matematika_verified_at)
            <span class="text-indigo-700 font-bold mt-0.5 block">
              Skor {{ $pendaftaran->matematika_skor }} / 100
              <span class="text-xxs font-normal text-slate-500">({{ $pendaftaran->matematika_benar }}/{{ $pendaftaran->matematika_total }} benar)</span>
            </span>
          @else
            <span class="text-slate-400 italic mt-0.5 block">Belum mengerjakan</span>
          @endif
        </div>
        @if($pendaftaran->diterima_di_jurusan)
        <div>
          <span class="text-purple-500 block font-semibold uppercase text-xxs">Diterima di Jurusan</span>
          <span class="text-purple-700 font-bold mt-0.5 block">{{ $pendaftaran->diterima_di_jurusan }}</span>
        </div>
        @endif
        @if($pendaftaran->ukuran_seragam)
        <div>
          <span class="text-purple-500 block font-semibold uppercase text-xxs">Ukuran Seragam</span>
          <span class="text-purple-700 font-bold mt-0.5 block">{{ $pendaftaran->ukuran_seragam }}</span>
        </div>
        @endif
        @if($pendaftaran->petugasWawancara)
        <div>
          <span class="text-slate-400 block font-semibold uppercase text-xxs">Petugas Pewawancara</span>
          <span class="text-slate-800 font-bold mt-0.5 block">{{ $pendaftaran->petugasWawancara->nama }}</span>
        </div>
        @endif
        @if($pendaftaran->status_yatim_piatu && $pendaftaran->status_yatim_piatu !== 'normal')
        <div>
          <span class="text-slate-400 block font-semibold uppercase text-xxs">Status Yatim/Piatu</span>
          <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xxs font-bold bg-amber-100 text-amber-700 uppercase">
            {{ str_replace('_', ' ', $pendaftaran->status_yatim_piatu) }}
          </span>
        </div>
        @endif
        @if($pendaftaran->total_tagihan)
        <div class="pt-2 border-t border-slate-50">
          <span class="text-slate-400 block font-semibold uppercase text-xxs">Total Tagihan</span>
          <span class="text-emerald-700 font-bold text-base mt-0.5 block">Rp {{ number_format($pendaftaran->total_tagihan, 0, ',', '.') }}</span>
          <span class="text-xxs text-slate-400">Ditetapkan: {{ $pendaftaran->biaya_petugas }}</span>
        </div>
        @endif
      </div>
    </div>

    {{-- Form Wawancara --}}
    <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center gap-2">
        <i class="fas fa-comments text-purple-600"></i>
        <h4 class="font-bold text-slate-850 text-sm">Formulir Wawancara, Gaya Belajar & Penetapan Biaya</h4>
      </div>

      @if(session('success'))
        <div class="mx-6 mt-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2">
          <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
      @endif

      @if($errors->any())
        <div class="mx-6 mt-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
          <div class="font-bold flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> Mohon periksa kembali isian formulir:
          </div>
          <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('petugas.wawancara.update', $pendaftaran->id) }}" class="p-6 space-y-6">
        @csrf @method('PUT')

        {{-- Section I: Gaya Belajar --}}
        <div class="space-y-4">
          <h5 class="text-xs font-bold text-purple-700 uppercase tracking-wider pb-1.5 border-b border-slate-100">
            I. Gaya Belajar &amp; Pemetaan Jurusan
          </h5>
          
          {{-- Hidden inputs to pass data to backend since visible inputs are disabled --}}
          <input type="hidden" name="gaya_belajar_tipe" value="{{ $pendaftaran->gaya_belajar_tipe }}">
          <input type="hidden" name="gaya_belajar_minat_bakat" value="{{ $pendaftaran->gaya_belajar_minat_bakat }}">
          <input type="hidden" name="gaya_belajar_catatan" value="{{ $pendaftaran->gaya_belajar_catatan }}">

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-1">
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Gaya Belajar <span class="text-slate-400">(Diisi mandiri oleh siswa)</span></label>
              <select disabled class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-not-allowed outline-none text-sm text-slate-800">
                <option value="">-- Pilih Tipe --</option>
                <option value="visual" {{ old('gaya_belajar_tipe', $pendaftaran->gaya_belajar_tipe) === 'visual' ? 'selected' : '' }}>Visual</option>
                <option value="auditori" {{ old('gaya_belajar_tipe', $pendaftaran->gaya_belajar_tipe) === 'auditori' ? 'selected' : '' }}>Auditori</option>
                <option value="kinestetik" {{ old('gaya_belajar_tipe', $pendaftaran->gaya_belajar_tipe) === 'kinestetik' ? 'selected' : '' }}>Kinestetik</option>
              </select>
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Minat Bakat / Hobi <span class="text-slate-400">(Diisi mandiri oleh siswa)</span></label>
              <input type="text" disabled value="{{ old('gaya_belajar_minat_bakat', $pendaftaran->gaya_belajar_minat_bakat) }}"
                     class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-not-allowed outline-none text-sm text-slate-800">
            </div>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Gaya Belajar &amp; Minat</label>
            <textarea disabled rows="2"
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-not-allowed outline-none text-sm text-slate-800 resize-none">{{ old('gaya_belajar_catatan', $pendaftaran->gaya_belajar_catatan) }}</textarea>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Hasil Tes Matematika Dasar <span class="text-slate-400">(Diisi mandiri oleh siswa)</span></label>
            <div class="px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 font-semibold flex flex-wrap items-center justify-between gap-2">
              @if($pendaftaran->matematika_verified_at)
                @php
                  $mtkSkor = (int) $pendaftaran->matematika_skor;
                  if ($mtkSkor >= 85) {
                      $mtkKategori = 'Sangat Baik';
                      $mtkClass = 'bg-emerald-100 text-emerald-700';
                  } elseif ($mtkSkor >= 70) {
                      $mtkKategori = 'Baik';
                      $mtkClass = 'bg-blue-100 text-blue-700';
                  } elseif ($mtkSkor >= 55) {
                      $mtkKategori = 'Cukup';
                      $mtkClass = 'bg-amber-100 text-amber-700';
                  } else {
                      $mtkKategori = 'Perlu Bimbingan';
                      $mtkClass = 'bg-rose-100 text-rose-700';
                  }
                @endphp
                <div>
                  Skor: <span class="text-indigo-700 font-bold">{{ $mtkSkor }} / 100</span>
                  <span class="text-xs font-normal text-slate-500 ml-2">(Benar {{ $pendaftaran->matematika_benar }} dari {{ $pendaftaran->matematika_total }} soal)</span>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $mtkClass }}">{{ $mtkKategori }}</span>
              @else
                <span class="text-slate-400 italic font-normal">Belum mengerjakan Tes Matematika Dasar</span>
              @endif
            </div>
          </div>
        </div>

        {{-- Section II: Minat Bakat (Wawancara) --}}
        @php
          $wd = $pendaftaran->wawancara_detail ?? [];
          $sumberInfo = old('sumber_informasi', $wd['sumber_informasi'] ?? []);
          $sumberLainnya = old('sumber_informasi_lainnya', $wd['sumber_informasi_lainnya'] ?? '');

          $btaqStatus = old('btaq_status', $wd['btaq_iqro']['status'] ?? '');
          $btaqKolom = old('btaq_kolom', $wd['btaq_iqro']['kolom'] ?? '');
          $btaqCatatan = old('btaq_catatan', $wd['btaq_iqro']['catatan'] ?? '');

          $sholatTarjih = old('bacaan_sholat_tarjih', $wd['bacaan_sholat']['sesuai_tarjih'] ?? '');
          $sholatLancar = old('bacaan_sholat_lancar', $wd['bacaan_sholat']['lancar'] ?? '');
          $sholatCatatan = old('bacaan_sholat_catatan', $wd['bacaan_sholat']['catatan'] ?? '');

          $nonAkadSeni = old('prestasi_non_akademik_seni', $wd['prestasi_non_akademik']['seni'] ?? '');
          $nonAkadOlahraga = old('prestasi_non_akademik_olahraga', $wd['prestasi_non_akademik']['olahraga'] ?? '');
          $nonAkadAgama = old('prestasi_non_akademik_agama', $wd['prestasi_non_akademik']['agama'] ?? '');
          $nonAkadCatatan = old('prestasi_non_akademik_catatan', $wd['prestasi_non_akademik']['catatan'] ?? '');

          $kerapihanRambut = old('kerapihan_rambut', $wd['kerapihan_penampilan']['rambut'] ?? '');
          $kerapihanPakaian = old('kerapihan_pakaian', $wd['kerapihan_penampilan']['pakaian'] ?? '');
          $kerapihanCatatan = old('kerapihan_catatan', $wd['kerapihan_penampilan']['catatan'] ?? '');

          $motivasiStatus = old('motivasi_status', $wd['motivasi_smk']['status'] ?? '');
          $motivasiCatatan = old('motivasi_catatan', $wd['motivasi_smk']['catatan'] ?? '');

          $akadStatus = old('prestasi_akademik_status', $wd['prestasi_akademik']['status'] ?? '');
          $akadCatatan = old('prestasi_akademik_catatan', $wd['prestasi_akademik']['catatan'] ?? '');
        @endphp

        <div class="space-y-4">
          <h5 class="text-xs font-bold text-purple-700 uppercase tracking-wider pb-1.5 border-b border-slate-100">
            II. Minat Bakat (Wawancara)
          </h5>

          <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold uppercase text-xxs tracking-wider">
                  <th class="py-3 px-3 w-10 text-center border-r border-slate-200">No</th>
                  <th class="py-3 px-4 border-r border-slate-200 min-w-[220px]">Minat Bakat (Wawancara)</th>
                  <th class="py-3 px-3 w-16 text-center border-r border-slate-200">Ya</th>
                  <th class="py-3 px-3 w-16 text-center border-r border-slate-200">Tidak</th>
                  <th class="py-3 px-4 min-w-[240px]">Catatan / Keterangan</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200 text-slate-700">
                {{-- 1. Informasi SMK MUSABA dari mana... --}}
                <tr class="hover:bg-slate-50/40">
                  <td class="py-3 px-3 text-center font-bold text-slate-500 border-r border-slate-200">1</td>
                  <td class="py-3 px-4 font-semibold border-r border-slate-200">
                    Informasi SMK MUSABA dari mana...
                  </td>
                  <td colspan="3" class="py-3 px-4">
                    <div class="flex flex-wrap items-center gap-3">
                      @foreach(['Promosi', 'Teman', 'Orang Tua', 'Lainnya'] as $sumber)
                        <label class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                          <input type="checkbox" name="sumber_informasi[]" value="{{ $sumber }}"
                                 {{ in_array($sumber, (array) $sumberInfo) ? 'checked' : '' }}
                                 class="w-4 h-4 rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                          <span class="font-medium text-slate-700">{{ $sumber }}</span>
                        </label>
                      @endforeach
                      <input type="text" name="sumber_informasi_lainnya" value="{{ $sumberLainnya }}"
                             placeholder="Lainnya (sebutkan)..."
                             class="flex-1 min-w-[160px] px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-xs">
                    </div>
                  </td>
                </tr>

                {{-- 2. Tes BTAQ-IQRO' --}}
                <tr class="hover:bg-slate-50/40">
                  <td class="py-3 px-3 text-center font-bold text-slate-500 border-r border-slate-200">2</td>
                  <td class="py-3 px-4 border-r border-slate-200">
                    <span class="font-semibold block">Tes BTAQ-IQRO' <span class="text-red-500">*</span></span>
                    <div class="mt-2 flex flex-wrap items-center gap-1.5">
                      <span class="text-xxs font-bold text-slate-500 mr-1">Kolom:</span>
                      @for($k = 1; $k <= 6; $k++)
                        <label class="inline-flex items-center justify-center cursor-pointer">
                          <input type="radio" name="btaq_kolom" value="{{ $k }}"
                                 {{ (string) $btaqKolom === (string) $k ? 'checked' : '' }}
                                 class="peer sr-only">
                          <span class="w-6 h-6 rounded-full border border-slate-300 text-xxs font-bold flex items-center justify-center text-slate-600 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-600 transition">
                            {{ $k }}
                          </span>
                        </label>
                      @endfor
                    </div>
                  </td>
                  <td class="py-3 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="btaq_status" value="ya" required
                           {{ $btaqStatus === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-3 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="btaq_status" value="tidak" required
                           {{ $btaqStatus === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-3 px-4">
                    <input type="text" name="btaq_catatan" value="{{ $btaqCatatan }}"
                           placeholder="Catatan Tes BTAQ-IQRO'..."
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-xs">
                  </td>
                </tr>

                {{-- 3. Bacaan sholat --}}
                <tr class="hover:bg-slate-50/40">
                  <td rowspan="2" class="py-3 px-3 text-center font-bold text-slate-500 border-r border-slate-200 align-top">3</td>
                  <td class="py-2.5 px-4 border-r border-slate-200">
                    <span class="font-semibold block">Bacaan sholat</span>
                    <span class="text-slate-600 block mt-0.5 pl-2">a. Sesuai Tarjih <span class="text-red-500">*</span></span>
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="bacaan_sholat_tarjih" value="ya" required
                           {{ $sholatTarjih === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="bacaan_sholat_tarjih" value="tidak" required
                           {{ $sholatTarjih === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td rowspan="2" class="py-3 px-4 align-middle">
                    <input type="text" name="bacaan_sholat_catatan" value="{{ $sholatCatatan }}"
                           placeholder="Catatan bacaan sholat..."
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-xs">
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/40">
                  <td class="py-2.5 px-4 border-r border-slate-200">
                    <span class="text-slate-600 block pl-2">b. Lancar <span class="text-red-500">*</span></span>
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="bacaan_sholat_lancar" value="ya" required
                           {{ $sholatLancar === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="bacaan_sholat_lancar" value="tidak" required
                           {{ $sholatLancar === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                </tr>

                {{-- 4. Prestasi non akademik --}}
                <tr class="hover:bg-slate-50/40">
                  <td rowspan="3" class="py-3 px-3 text-center font-bold text-slate-500 border-r border-slate-200 align-top">4</td>
                  <td class="py-2.5 px-4 border-r border-slate-200">
                    <span class="font-semibold block">Prestasi non akademik</span>
                    <span class="text-slate-600 block mt-0.5 pl-2">a. Seni <span class="text-red-500">*</span></span>
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="prestasi_non_akademik_seni" value="ya" required
                           {{ $nonAkadSeni === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="prestasi_non_akademik_seni" value="tidak" required
                           {{ $nonAkadSeni === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td rowspan="3" class="py-3 px-4 align-middle">
                    <input type="text" name="prestasi_non_akademik_catatan" value="{{ $nonAkadCatatan }}"
                           placeholder="Catatan prestasi non akademik..."
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-xs">
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/40">
                  <td class="py-2.5 px-4 border-r border-slate-200">
                    <span class="text-slate-600 block pl-2">b. Olahraga <span class="text-red-500">*</span></span>
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="prestasi_non_akademik_olahraga" value="ya" required
                           {{ $nonAkadOlahraga === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="prestasi_non_akademik_olahraga" value="tidak" required
                           {{ $nonAkadOlahraga === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/40">
                  <td class="py-2.5 px-4 border-r border-slate-200">
                    <span class="text-slate-600 block pl-2">c. Agama <span class="text-red-500">*</span></span>
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="prestasi_non_akademik_agama" value="ya" required
                           {{ $nonAkadAgama === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="prestasi_non_akademik_agama" value="tidak" required
                           {{ $nonAkadAgama === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                </tr>

                {{-- 5. Kerapihan dan penampilan --}}
                <tr class="hover:bg-slate-50/40">
                  <td rowspan="2" class="py-3 px-3 text-center font-bold text-slate-500 border-r border-slate-200 align-top">5</td>
                  <td class="py-2.5 px-4 border-r border-slate-200">
                    <span class="font-semibold block">Kerapihan dan penampilan</span>
                    <span class="text-slate-600 block mt-0.5 pl-2">a. Rambut <span class="text-red-500">*</span></span>
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="kerapihan_rambut" value="ya" required
                           {{ $kerapihanRambut === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="kerapihan_rambut" value="tidak" required
                           {{ $kerapihanRambut === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td rowspan="2" class="py-3 px-4 align-middle">
                    <input type="text" name="kerapihan_catatan" value="{{ $kerapihanCatatan }}"
                           placeholder="Catatan kerapihan & penampilan..."
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-xs">
                  </td>
                </tr>
                <tr class="hover:bg-slate-50/40">
                  <td class="py-2.5 px-4 border-r border-slate-200">
                    <span class="text-slate-600 block pl-2">b. Pakaian <span class="text-red-500">*</span></span>
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="kerapihan_pakaian" value="ya" required
                           {{ $kerapihanPakaian === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-2.5 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="kerapihan_pakaian" value="tidak" required
                           {{ $kerapihanPakaian === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                </tr>

                {{-- 6. Motivasi masuk ke SMK --}}
                <tr class="hover:bg-slate-50/40">
                  <td class="py-3 px-3 text-center font-bold text-slate-500 border-r border-slate-200">6</td>
                  <td class="py-3 px-4 font-semibold border-r border-slate-200">
                    Motivasi masuk ke SMK <span class="text-red-500">*</span>
                  </td>
                  <td class="py-3 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="motivasi_status" value="ya" required
                           {{ $motivasiStatus === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-3 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="motivasi_status" value="tidak" required
                           {{ $motivasiStatus === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-3 px-4">
                    <input type="text" name="motivasi_catatan" value="{{ $motivasiCatatan }}"
                           placeholder="Catatan motivasi masuk SMK..."
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-xs">
                  </td>
                </tr>

                {{-- 7. Prestasi akademik [ adanya Sertifikat ] --}}
                <tr class="hover:bg-slate-50/40">
                  <td class="py-3 px-3 text-center font-bold text-slate-500 border-r border-slate-200">7</td>
                  <td class="py-3 px-4 font-semibold border-r border-slate-200">
                    Prestasi akademik <span class="text-slate-500 font-normal">[ adanya Sertifikat ]</span> <span class="text-red-500">*</span>
                  </td>
                  <td class="py-3 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="prestasi_akademik_status" value="ya" required
                           {{ $akadStatus === 'ya' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-3 px-3 text-center border-r border-slate-200">
                    <input type="radio" name="prestasi_akademik_status" value="tidak" required
                           {{ $akadStatus === 'tidak' ? 'checked' : '' }}
                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500 cursor-pointer">
                  </td>
                  <td class="py-3 px-4">
                    <input type="text" name="prestasi_akademik_catatan" value="{{ $akadCatatan }}"
                           placeholder="Catatan prestasi akademik / sertifikat..."
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-xs">
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Pewawancara <span class="text-red-500">*</span></label>
              <select name="petugas_wawancara_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-sm text-slate-800 bg-white">
                <option value="">-- Pilih Pewawancara --</option>
                @foreach($pewawancaras as $pewawancara)
                  <option value="{{ $pewawancara->id }}" {{ old('petugas_wawancara_id', $pendaftaran->petugas_wawancara_id) == $pewawancara->id ? 'selected' : '' }}>
                    {{ $pewawancara->nama }} @if($pewawancara->jabatan) ({{ $pewawancara->jabatan }}) @endif
                  </option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Wawancara Khusus</label>
              <textarea name="wawancara_catatan" rows="2" placeholder="Catatan khusus kesepakatan orang tua, komitmen kepatuhan tata tertib sekolah, dll..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-sm text-slate-800 resize-none">{{ old('wawancara_catatan', $pendaftaran->wawancara_catatan) }}</textarea>
            </div>
          </div>
        </div>

        {{-- Section III: Status Kelulusan, Program Keahlian Diterima & Seragam --}}
        <div class="space-y-4">
          <h5 class="text-xs font-bold text-purple-700 uppercase tracking-wider pb-1.5 border-b border-slate-100">
            III. Status Kelulusan, Program Keahlian Diterima &amp; Seragam
          </h5>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Kelulusan Siswa <span class="text-red-500">*</span></label>
              <select name="status" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-sm text-slate-800 bg-white">
                <option value="diterima" {{ old('status', $pendaftaran->status) === 'diterima' || !in_array($pendaftaran->status, ['diterima', 'ditolak']) ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ old('status', $pendaftaran->status) === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Program Keahlian Diterima <span class="text-red-500">*</span></label>
              <select name="diterima_di_jurusan" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-purple-100 focus:border-purple-500 outline-none text-sm text-slate-800 bg-white">
                <option value="">-- Pilih Jurusan --</option>
                @foreach([
                  'TKR' => 'TKR (Otomotif Mobil)',
                  'TPM' => 'Teknik Pemesinan (Mesin)',
                  'TAV' => 'Teknik Audio Video (Elektronika)',
                  'TBSM' => 'TSM (Otomotif Motor)',
                  'RPL' => 'Rekayasa Perangkat Lunak (Komputer)'
                ] as $code => $name)
                  <option value="{{ $code }}" {{ old('diterima_di_jurusan', $pendaftaran->diterima_di_jurusan ?? $pendaftaran->pil1) === $code ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>

        {{-- Section IV: Penetapan Biaya --}}
        <div class="space-y-4">
          <h5 class="text-xs font-bold text-emerald-700 uppercase tracking-wider pb-1.5 border-b border-emerald-100">
            <i class="fas fa-money-bill-wave mr-1"></i> IV. Penetapan Biaya Pendaftaran
          </h5>

          @if($gelombangAktif && $gelombangAktif->potongan_subsidi > 0)
          <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3 text-xs text-emerald-700 flex items-start gap-2">
            <i class="fas fa-tag mt-0.5"></i>
            <div>
              <span class="font-bold">Subsidi Gelombang Aktif ({{ $gelombangAktif->nama_gelombang }}):</span>
              Potongan sebesar <strong>Rp {{ number_format($gelombangAktif->potongan_subsidi, 0, ',', '.') }}</strong> akan diaplikasikan otomatis.
            </div>
          </div>
          @endif

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Nominal SPP (Rp) <span class="text-red-500">*</span></label>
              <input type="text" inputmode="numeric" name="biaya_spp" id="biaya_spp" required
                     value="{{ old('biaya_spp', isset($pendaftaran->biaya_spp) ? (int) $pendaftaran->biaya_spp : '') }}"
                     placeholder="Masukkan nominal SPP"
                     class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none text-sm font-mono text-slate-800 format-rupiah"
                     oninput="hitungTotal()">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Dana Awal Tahun (Rp) <span class="text-red-500">*</span></label>
              <input type="text" inputmode="numeric" name="biaya_dana_awal_tahun" id="biaya_dana_awal_tahun" required
                     value="{{ old('biaya_dana_awal_tahun', isset($pendaftaran->biaya_dana_awal_tahun) ? (int) $pendaftaran->biaya_dana_awal_tahun : (isset($gelombangAktif) ? (int) $gelombangAktif->biaya_zakat_default : 0)) }}"
                     class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none text-sm font-mono text-slate-800 format-rupiah"
                     oninput="hitungTotal()">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Nominal Infaq (Rp) <span class="text-red-500">*</span></label>
              <input type="text" inputmode="numeric" name="biaya_infaq" id="biaya_infaq" required
                     value="{{ old('biaya_infaq', isset($pendaftaran->biaya_infaq) ? (int) $pendaftaran->biaya_infaq : 0) }}"
                     class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none text-sm font-mono text-slate-800 format-rupiah"
                     oninput="hitungTotal()">
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Potongan Subsidi (Rp) <span class="text-slate-400">(Berdasarkan Gelombang)</span></label>
              <input type="text" inputmode="numeric" id="biaya_potongan" readonly
                     value="{{ (isset($pendaftaran->biaya_potongan) && $pendaftaran->biaya_potongan > 0) ? (int) $pendaftaran->biaya_potongan : (isset($gelombangAktif) ? (int) $gelombangAktif->potongan_subsidi : 0) }}"
                     class="w-full px-4 py-2.5 rounded-xl border border-slate-250 bg-slate-50 cursor-not-allowed outline-none text-sm font-mono text-slate-500 format-rupiah">
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Yatim/Piatu <span class="text-red-500">*</span></label>
              <select name="status_yatim_piatu" id="status_yatim_piatu" required
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-100 focus:border-emerald-500 outline-none text-sm text-slate-800 bg-white"
                      onchange="updateBiayaStatus()">
                <option value="normal" {{ old('status_yatim_piatu', $pendaftaran->status_yatim_piatu ?? 'normal') === 'normal' ? 'selected' : '' }}>Bukan Yatim/Piatu (Normal)</option>
                <option value="yatim" {{ old('status_yatim_piatu', $pendaftaran->status_yatim_piatu) === 'yatim' ? 'selected' : '' }}>Yatim (SPP 0, Infaq &amp; Dana Awal Tahun Tetap)</option>
                <option value="piatu" {{ old('status_yatim_piatu', $pendaftaran->status_yatim_piatu) === 'piatu' ? 'selected' : '' }}>Piatu (SPP 50%, Infaq &amp; Dana Awal Tahun Tetap)</option>
                <option value="yatim_piatu" {{ old('status_yatim_piatu', $pendaftaran->status_yatim_piatu) === 'yatim_piatu' ? 'selected' : '' }}>Yatim Piatu (Infaq 0, SPP 50%, Dana Awal Tahun 50%)</option>
              </select>
            </div>
          </div>

          {{-- Preview Total Tagihan --}}
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-center justify-between">
            <div class="text-xs text-slate-500">
              <span id="preview_formula">Dana Awal Tahun + Infaq − Potongan = <strong>Total Tagihan</strong></span>
            </div>
            <div class="text-right">
              <span class="text-xxs text-slate-400 block">Total Tagihan Siswa</span>
              <span id="preview_total" class="text-2xl font-bold text-emerald-600">Rp 0</span>
            </div>
          </div>
        </div>

        <button type="submit" class="w-full py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl text-sm transition shadow-sm">
          <i class="fas fa-save mr-2"></i> Simpan Hasil Wawancara, Tes &amp; Biaya
        </button>
      </form>
    </div>

  </div>

</div>

<script>
const defaultSpp = {{ $gelombangAktif->biaya_spp_default ?? 0 }};
const defaultBiayaPendidikan = {{ $gelombangAktif->biaya_zakat_default ?? 0 }};

let baseSpp = defaultSpp;
let baseDat = defaultBiayaPendidikan;
let baseInfaq = 0;

function parseNominal(value) {
    if (!value && value !== 0) return 0;
    const clean = value.toString().replace(/\./g, '').replace(/[^0-9]/g, '');
    return parseFloat(clean) || 0;
}

function formatRupiahGlobal(value) {
    if (!value && value !== 0) return '';
    let str = value.toString();
    
    if (str.endsWith('.00')) {
        str = str.slice(0, -3);
    }
    
    let clean = str.replace(/[^0-9]/g, '');
    
    if (clean.length > 1) {
        clean = clean.replace(/^0+/, '');
        if (clean === '') {
            clean = '0';
        }
    }
    
    return clean.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function updateBiayaStatus() {
  const status = document.getElementById('status_yatim_piatu').value;
  const sppInput = document.getElementById('biaya_spp');
  const datInput = document.getElementById('biaya_dana_awal_tahun');
  const infaqInput = document.getElementById('biaya_infaq');
  
  if (status === 'yatim') {
    sppInput.value = '0';
    datInput.value = formatRupiahGlobal(baseDat);
    infaqInput.value = formatRupiahGlobal(baseInfaq);
  } else if (status === 'piatu') {
    sppInput.value = formatRupiahGlobal(Math.round(baseSpp * 0.5));
    datInput.value = formatRupiahGlobal(baseDat);
    infaqInput.value = formatRupiahGlobal(baseInfaq);
  } else if (status === 'yatim_piatu') {
    sppInput.value = formatRupiahGlobal(Math.round(baseSpp * 0.5));
    datInput.value = formatRupiahGlobal(Math.round(baseDat * 0.5));
    infaqInput.value = '0';
  } else {
    sppInput.value = formatRupiahGlobal(baseSpp);
    datInput.value = formatRupiahGlobal(baseDat);
    infaqInput.value = formatRupiahGlobal(baseInfaq);
  }
  
  hitungTotal();
}

function hitungTotal() {
  const sppStr   = document.getElementById('biaya_spp').value || '';
  const datStr   = document.getElementById('biaya_dana_awal_tahun').value || '';
  const infaqStr = document.getElementById('biaya_infaq').value || '';
  const potStr   = document.getElementById('biaya_potongan').value || '';

  const spp      = parseFloat(sppStr.replace(/\./g, '')) || 0;
  const dat      = parseFloat(datStr.replace(/\./g, '')) || 0;
  const infaq    = parseFloat(infaqStr.replace(/\./g, '')) || 0;
  const potongan = parseFloat(potStr.replace(/\./g, '')) || 0;

  const total    = Math.max(0, dat + infaq - potongan);

  document.getElementById('preview_total').textContent = 'Rp ' + total.toLocaleString('id-ID');
  document.getElementById('preview_formula').innerHTML =
    'Dana Awal (Rp ' + dat.toLocaleString('id-ID') + ') + Infaq (Rp ' + infaq.toLocaleString('id-ID') + ') − Potongan (Rp ' + potongan.toLocaleString('id-ID') + ') = <strong>Total Tagihan: Rp ' + total.toLocaleString('id-ID') + '</strong><br><span class="text-slate-400">(SPP Rp ' + spp.toLocaleString('id-ID') + ' Terpisah)</span>';
}

document.addEventListener('DOMContentLoaded', function() {
    function formatRupiah(value) {
        if (!value && value !== 0) return '';
        let str = value.toString();
        
        if (str.endsWith('.00')) {
            str = str.slice(0, -3);
        }
        
        let clean = str.replace(/[^0-9]/g, '');
        
        if (clean.length > 1) {
            clean = clean.replace(/^0+/, '');
            if (clean === '') {
                clean = '0';
            }
        }
        
        return clean.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    const inputs = document.querySelectorAll('.format-rupiah');
    inputs.forEach(input => {
        if (input.value) {
            input.value = formatRupiah(input.value);
        }

        input.addEventListener('input', function() {
            let cursorPosition = this.selectionStart;
            let originalLength = this.value.length;
            
            let formatted = formatRupiah(this.value);
            this.value = formatted;
            
            let newLength = formatted.length;
            cursorPosition = cursorPosition + (newLength - originalLength);
            this.setSelectionRange(cursorPosition, cursorPosition);

            const currentStatus = document.getElementById('status_yatim_piatu').value;
            if (this.id === 'biaya_spp' && currentStatus === 'normal') {
                baseSpp = parseNominal(this.value);
            } else if (this.id === 'biaya_dana_awal_tahun' && currentStatus !== 'yatim_piatu') {
                baseDat = parseNominal(this.value);
            } else if (this.id === 'biaya_infaq' && currentStatus !== 'yatim_piatu') {
                baseInfaq = parseNominal(this.value);
            }
            
            // Trigger recalculation on input
            hitungTotal();
        });
    });

    const initialStatus = document.getElementById('status_yatim_piatu').value;
    const sppVal = document.getElementById('biaya_spp').value;
    const datVal = document.getElementById('biaya_dana_awal_tahun').value;
    const infaqVal = document.getElementById('biaya_infaq').value;

    const initialSpp = parseNominal(sppVal);
    const initialDat = parseNominal(datVal);
    const initialInfaq = parseNominal(infaqVal);

    if (initialStatus === 'yatim') {
        baseSpp = defaultSpp;
        baseDat = datVal !== '' ? initialDat : defaultBiayaPendidikan;
        baseInfaq = initialInfaq;
    } else if (initialStatus === 'piatu') {
        baseSpp = defaultSpp > 0 ? defaultSpp : initialSpp * 2;
        baseDat = datVal !== '' ? initialDat : defaultBiayaPendidikan;
        baseInfaq = initialInfaq;
    } else if (initialStatus === 'yatim_piatu') {
        baseSpp = defaultSpp > 0 ? defaultSpp : initialSpp * 2;
        baseDat = defaultBiayaPendidikan > 0 ? defaultBiayaPendidikan : initialDat * 2;
        baseInfaq = initialInfaq;
    } else {
        baseSpp = sppVal !== '' ? initialSpp : defaultSpp;
        baseDat = datVal !== '' ? initialDat : defaultBiayaPendidikan;
        baseInfaq = initialInfaq;
    }

    // Recalculate on load (since formatRupiah is applied first)
    hitungTotal();

    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            form.querySelectorAll('.format-rupiah').forEach(input => {
                input.value = input.value.replace(/\./g, '');
            });
        });
    });
});
</script>
@endsection

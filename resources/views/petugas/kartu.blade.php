<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kartu Calon Murid Baru — {{ $pendaftaran->no_daftar }}</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 12px;
      color: #000;
      background: #f5f5f5;
      padding: 20px;
    }

    /* ========== PRINT CONTROLS ========== */
    .print-controls {
      max-width: 780px;
      margin: 0 auto 15px;
      display: flex;
      gap: 10px;
      justify-content: flex-end;
    }
    .btn-print {
      background: #1d4ed8; color: #fff;
      border: none; padding: 10px 22px; border-radius: 8px;
      font-size: 13px; font-weight: bold; cursor: pointer;
    }
    .btn-back {
      background: #64748b; color: #fff;
      border: none; padding: 10px 18px; border-radius: 8px;
      font-size: 13px; font-weight: bold; cursor: pointer; text-decoration: none;
      display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-back:hover { background: #475569; }

    /* ========== KARTU ========== */
    #kartu {
      max-width: 780px;
      margin: 0 auto;
      background: #fff;
      border: 1px solid #aaa;
      padding: 0;
    }

    /* KOP */
    #kop {
      display: flex;
      align-items: center;
      padding: 4px 8px;
      border-bottom: 2px double #333;
      background: #EAF7FF;
      gap: 8px;
    }
    #kop .logo img { width: 44px; height: 44px; object-fit: contain; }
    #kop .nama-sekolah {
      flex: 1;
      text-align: center;
      font-family: Arial, Helvetica, sans-serif;
      line-height: 1.15;
    }
    #kop .nama-sekolah h4 { font-size: 7.5px; font-weight: bold; margin-bottom: 1px; }
    #kop .nama-sekolah h2 { font-size: 12px; font-weight: bold; margin-bottom: 1px; }
    #kop .nama-sekolah h5 { font-size: 6.5px; font-weight: normal; margin-bottom: 1px; }
    #kop .nama-sekolah h3 { font-size: 9px; font-weight: bold; margin-bottom: 1px; }
    #kop .nama-sekolah p { font-size: 7.5px; }
    #kop .kode-form {
      font-size: 7.5px; text-align: center;
      border-left: 1px solid #aaa; padding-left: 8px;
      white-space: nowrap; color: #333;
    }

    /* Lembar + Judul */
    .lembar {
      font-style: italic; font-weight: bold; text-decoration: underline;
      padding: 2px 8px; font-size: 9px; border-bottom: 1px solid #ddd;
    }
    .judul-kartu {
      text-align: center; font-size: 12.5px; font-weight: bold;
      text-decoration: underline; padding: 3px;
      border-bottom: 1px solid #ddd;
    }

    /* ISI KARTU */
    .isi-kartu { padding: 0 6px 5px; }

    .main-table { width: 100%; border-collapse: collapse; margin-top: 3px; }
    .main-table td { vertical-align: top; padding: 1px 3px; font-size: 9.5px; }

    /* Kolom foto + jurusan */
    .col-foto {
      width: 138px;
      text-align: center;
      vertical-align: top;
      padding: 4px !important;
      border-right: 1px solid #ccc;
    }
    .col-foto img.foto-siswa {
      width: 82px; height: 102px; object-fit: cover;
      border: 1.5px solid #999; display: block; margin: 0 auto 4px;
    }
    .col-foto .no-foto {
      width: 82px; height: 102px; background: #f0f0f0;
      border: 1.5px dashed #aaa; margin: 0 auto 4px;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      color: #999; font-size: 8.5px;
    }
    .jurusan-box { text-align: left; margin-top: 3px; font-size: 8.5px; line-height: 1.25; }
    .jurusan-box label { font-weight: bold; display: block; margin-bottom: 2px; }
    .jurusan-box .jur-row { display: flex; gap: 4px 6px; flex-wrap: wrap; align-items: center; }
    .jurusan-box input[type="checkbox"] { margin-right: 2px; width: 10px; height: 10px; vertical-align: middle; }

    /* Kolom data */
    .col-data { padding: 3px 6px !important; }
    .row-data td { padding: 1px 3px !important; font-size: 9.5px; line-height: 1.25; }
    .row-data td.lbl { width: 92px; color: #333; }
    .row-data td.sep { width: 8px; }
    .row-data td.val { font-weight: bold; }

    /* Tabel Kegiatan PPDB */
    .ppdb-table {
      width: 100%; border-collapse: collapse;
      margin-top: 3px; font-size: 8.5px;
    }
    .ppdb-table th {
      background: #000; color: #fff;
      padding: 2.5px 4px; text-align: center;
      font-size: 8px; border: 1px solid #333;
    }
    .ppdb-table td {
      border: 1px solid #333; padding: 2.5px 4px;
      height: 18px; text-align: center; font-size: 8.5px;
    }

    /* Kelengkapan Berkas + TTD */
    .bottom-section {
      border: 1px solid #333; margin: 4px 0 2px;
      width: 100%;
    }
    .bottom-inner {
      display: flex; width: 100%;
    }
    .berkas-col {
      flex: 1; padding: 4px 6px;
      border-right: 1px solid #333; font-size: 8.5px;
      line-height: 1.25;
    }
    .berkas-col strong { display: block; margin-bottom: 2px; font-size: 9px; }
    .berkas-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 1px 6px;
    }
    .berkas-item { display: flex; align-items: center; gap: 3px; margin: 0; }
    .berkas-item input[type="checkbox"] { flex-shrink: 0; width: 10px; height: 10px; }

    .luar-daerah { margin-top: 3px; font-size: 8.5px; }
    .luar-daerah strong { display: block; margin-bottom: 1px; font-size: 9px; }
    .luar-daerah-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 1px 6px;
    }

    .ttd-col {
      width: 145px; padding: 4px 6px;
      text-align: center; font-size: 8.5px; line-height: 1.25;
    }
    .ttd-space { height: 28px; }

    /* NB */
    .nb-bar {
      background: #30f546; font-size: 8.5px; font-weight: bold;
      padding: 3px 6px; text-align: center;
    }

    /* Footer */
    .footer-kartu {
      background: #333; color: #fff;
      text-align: center; padding: 3px 8px;
      font-style: italic; font-weight: bold; font-size: 9.5px;
    }

    /* ========== PRINT ========== */
    @page {
      size: A4 portrait;
      margin: 6mm 8mm;
    }
    @media print {
      body { background: #fff; padding: 0; font-size: 9.5px; }
      .print-controls { display: none !important; }
      #kartu { border: 1px solid #888; max-width: 100%; }
      #kop, .ppdb-table th, .nb-bar, .footer-kartu {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>

  {{-- Print Controls --}}
  <div class="print-controls">
    <a href="{{ route('petugas.show', $pendaftaran) }}" class="btn-back">
      ← Kembali
    </a>
    <button class="btn-print" onclick="window.print()">
      🖨️ Cetak Kartu
    </button>
  </div>

  <div id="kartu">

    {{-- KOP --}}
    <div id="kop">
      <div class="logo">
        <img src="https://ppdb.smkmuh1bantul.sch.id/ppdb/gambar/musaba%20logo.png"
             alt="Logo"
             onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e6/Muhammadiyah_Logo.svg'">
      </div>
      <div class="nama-sekolah">
        <h4>MAJELIS PENDIDIKAN DASAR DAN MENENGAH<br>PIMPINAN DAERAH MUHAMMADIYAH BANTUL</h4>
        <h2>SMK MUHAMMADIYAH 1 BANTUL</h2>
        <h5>TEKNIK AUDIO VIDEO, TEKNIK PEMESINAN (MESIN), TKR (OTOMOTIF MOBIL), PENGEMBANGAN PERANGKAT LUNAK DAN GIM, TSM (OTOMOTIF MOTOR)</h5>
        <h3>Terakreditasi "A"</h3>
        <p>Jl. Parangtritis KM 12, Manding Trirenggo, Bantul 55714 Yogyakarta Telp. (0274) 367954</p>
      </div>
      <div class="kode-form">
        HUM/SPMB/FO-002<br>
        <hr style="margin:3px 0;">
        Rev.04 / 03 November 2025
      </div>
    </div>

    <div class="lembar">Lembar Untuk Siswa</div>
    <div class="judul-kartu">KARTU CALON MURID BARU</div>

    <div class="isi-kartu">
      <table class="main-table">
        <tr>
          {{-- KOLOM FOTO --}}
          <td class="col-foto" rowspan="8">
            @if($pendaftaran->foto_siswa)
              <img class="foto-siswa"
                   src="{{ asset('storage/' . $pendaftaran->foto_siswa) }}"
                   alt="Foto {{ $pendaftaran->nama_lengkap }}">
            @else
              <div class="no-foto">
                <span style="font-size:24px;">👤</span>
                <span>Foto Belum<br>Tersedia</span>
              </div>
            @endif

            <div class="jurusan-box">
              <label>Diterima pada Jurusan :</label>
              <div class="jur-row">
                <span><input type="checkbox"> TKR (Otomotif Mobil)</span>
                <span><input type="checkbox"> TSM (Otomotif Motor)</span>
                <span><input type="checkbox"> Teknik Pemesinan (Mesin)</span>
              </div>
              <div class="jur-row" style="margin-top:3px;">
                <span><input type="checkbox"> TAV</span>
                <span><input type="checkbox"> RPL</span>
              </div>
            </div>
          </td>

          {{-- KOLOM DATA --}}
          <td class="col-data">
            <table class="row-data" style="width:100%;">
              <tr>
                <td class="lbl">Nomor Pendataan</td>
                <td class="sep">:</td>
                <td class="val" style="font-size:11px; letter-spacing:0.4px;">{{ $pendaftaran->no_daftar }}</td>
              </tr>
              <tr>
                <td class="lbl">Nama Lengkap</td>
                <td class="sep">:</td>
                <td class="val">{{ $pendaftaran->nama_lengkap }}</td>
              </tr>
              <tr>
                <td class="lbl">Nama Ayah</td>
                <td class="sep">:</td>
                <td class="val">{{ strtoupper($pendaftaran->nama_ayah) }} ({{ strtoupper($pendaftaran->pekerjaan_ayah) }})</td>
              </tr>
              <tr>
                <td class="lbl">Nama Ibu</td>
                <td class="sep">:</td>
                <td class="val">{{ $pendaftaran->nama_ibu ? strtoupper($pendaftaran->nama_ibu) . ' (' . strtoupper($pendaftaran->pekerjaan_ibu ?? '-') . ')' : '-' }}</td>
              </tr>
              <tr>
                <td class="lbl">Alamat</td>
                <td class="sep">:</td>
                <td class="val" style="font-weight:normal;">
                  @php
                    $alamat = collect([
                      $pendaftaran->dusun_asal ? 'Dsn. ' . $pendaftaran->dusun_asal : null,
                      'RT:' . $pendaftaran->rt_asal,
                      $pendaftaran->rw_asal ? 'RW:' . $pendaftaran->rw_asal : null,
                      $pendaftaran->desa_asal,
                      $pendaftaran->kecamatan_asal,
                      $pendaftaran->kabupaten_asal,
                      $pendaftaran->provinsi_asal,
                    ])->filter()->implode(', ');
                  @endphp
                  {{ strtoupper($alamat) }}
                </td>
              </tr>
              <tr>
                <td class="lbl">No HP Orang Tua</td>
                <td class="sep">:</td>
                <td class="val">{{ $pendaftaran->no_hp_ortu }}</td>
              </tr>
              <tr>
                <td class="lbl">Asal SMP / MTs</td>
                <td class="sep">:</td>
                <td class="val">{{ strtoupper($pendaftaran->asal_sekolah) }}</td>
              </tr>
            </table>

            {{-- Kegiatan PPDB --}}
            <div style="margin-top: 4px;">
              <strong style="font-size:9px;">Kegiatan PPDB</strong>
              <table class="ppdb-table" style="margin-top:2px;">
                <thead>
                  <tr>
                    <th>Pendataan</th>
                    <th>Uji Kesehatan</th>
                    <th>Uji Pengetahuan</th>
                    <th>Tes Al-Islam</th>
                    <th>Wawancara</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>{{ $pendaftaran->verified_at ? $pendaftaran->verified_at->format('Y-m-d') : ($pendaftaran->created_at ? $pendaftaran->created_at->format('Y-m-d') : '&nbsp;') }}</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                  </tr>
                </tbody>
              </table>
            </div>

          </td>
        </tr>
      </table>

      {{-- KELENGKAPAN BERKAS + TTD --}}
      <div class="bottom-section">
        <div class="bottom-inner">
          {{-- Berkas --}}
          <div class="berkas-col">
            <strong>Kelengkapan Berkas</strong>
            @php
              $berkasLengkap = $pendaftaran->berkas_lengkap ?? [];
              $berkasItems = [
                'ijazah_asli'  => 'Ijazah / SKHUN asli',
                'ijazah_copy'  => 'Fotocopy Ijazah / SKHUN',
                'formulir'     => 'Formulir Pendataan',
                'foto_3x4'     => 'Foto 3x4 (3 lembar)',
                'akta_copy'    => 'Fotocopy Akta Kelahiran',
                'kk_copy'      => 'Fotocopy Kartu Keluarga',
                'rapor_copy'   => 'Fotocopy Rapor Sem. V',
              ];
            @endphp
            <div class="berkas-grid">
              @foreach($berkasItems as $key => $label)
              <div class="berkas-item">
                <input type="checkbox" {{ in_array($key, $berkasLengkap) ? 'checked' : '' }} disabled>
                <span>{{ $label }}</span>
              </div>
              @endforeach
            </div>

            <div class="luar-daerah">
              <strong>Luar Daerah</strong>
              <div class="luar-daerah-grid">
                <div class="berkas-item"><input type="checkbox" disabled> <span>Rekomendasi Dinas Pendidikan</span></div>
                <div class="berkas-item"><input type="checkbox" disabled> <span>SKKB Sekolah / Kepolisian</span></div>
                <div class="berkas-item"><input type="checkbox" disabled> <span>Ket. Bebas NAPZA</span></div>
              </div>
            </div>
          </div>

          {{-- TTD Petugas --}}
          <div class="ttd-col">
            <p>Bantul, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Petugas Pendataan,</p>
            <div class="ttd-space"></div>
            <p>( ............................. )</p>
          </div>
        </div>

        {{-- NB --}}
        <div class="nb-bar">
          Pendaftaran ulang dilakukan paling lambat 1 Minggu setelah Pemantapan Jurusan
        </div>
      </div>

    </div>

    {{-- FOOTER --}}
    <div class="footer-kartu">Selamat Datang Di Sekolah Yang Terampil dan Mulia</div>
  </div>

  <script>
    // Auto print on load
    window.addEventListener('DOMContentLoaded', () => {
      // Allow manual print instead of auto
    });
  </script>
</body>
</html>

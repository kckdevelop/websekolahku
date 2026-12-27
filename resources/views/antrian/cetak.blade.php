<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk Antrian {{ $antrian->nomor_antrian }}</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    @page {
      size: 58mm 62mm;
      margin: 2mm 3mm;
    }
    html, body {
      width: 100%;
      height: auto;
      min-height: 0;
    }
    body {
      font-family: 'Courier New', Courier, monospace;
      max-width: 48mm;
      margin: 0 auto;
      text-align: center;
      color: #000;
      padding: 2px 0;
      line-height: 1.25;
      word-wrap: break-word;
    }
    .school { font-size: 10.5px; font-weight: bold; margin-bottom: 1px; }
    .sub { font-size: 9px; margin-bottom: 4px; }
    .divider { border-top: 1px dashed #000; margin: 4px 0; }
    .label { font-size: 9.5px; margin-top: 2px; }
    .nomor { font-size: 32px; font-weight: bold; line-height: 1.1; margin: 4px 0; letter-spacing: 1px; }
    .unit { font-size: 10.5px; font-weight: bold; margin-bottom: 2px; }
    .time { font-size: 9px; }
    .footer { font-size: 8.5px; margin-top: 4px; }
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body onload="window.print()">
  <div class="school">{{ $schoolSetting->nama_sekolah }}</div>
  <div class="sub">ANTRIAN LAYANAN PPDB</div>
  <div class="divider"></div>
  <div class="label">NOMOR ANTRIAN</div>
  <div class="nomor">{{ $antrian->nomor_antrian }}</div>
  <div class="unit">{{ $antrian->unit->unit }}</div>
  <div class="time">{{ $antrian->created_at->format('d-m-Y H:i:s') }}</div>
  <div class="divider"></div>
  <div class="footer">
    Silakan menunggu hingga nomor Anda dipanggil.<br>
    Terima kasih.
  </div>
</body>
</html>


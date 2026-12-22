<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk Antrian {{ $antrian->nomor_antrian }}</title>
  <style>
    @page { margin: 4mm; }
    body {
      font-family: 'Courier New', Courier, monospace;
      width: 72mm;
      margin: 0 auto;
      text-align: center;
      color: #000;
      padding: 8px 4px;
    }
    .school { font-size: 14px; font-weight: bold; margin-bottom: 2px; }
    .sub { font-size: 11px; margin-bottom: 8px; }
    .divider { border-top: 1px dashed #000; margin: 8px 0; }
    .label { font-size: 12px; margin-top: 6px; }
    .nomor { font-size: 42px; font-weight: bold; margin: 8px 0; letter-spacing: 2px; }
    .unit { font-size: 13px; font-weight: bold; margin-bottom: 4px; }
    .time { font-size: 11px; }
    .footer { font-size: 11px; margin-top: 10px; }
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


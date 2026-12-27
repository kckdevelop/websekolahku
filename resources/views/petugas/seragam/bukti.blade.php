<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tanda Bukti Pemesanan Seragam – {{ $pesanan->kode_pemesanan }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background: #0f172a;
      min-height: 100vh;
      padding: 24px 16px;
      color: #1e293b;
    }
    .controls {
      max-width: 720px;
      margin: 0 auto 16px;
      display: flex;
      gap: 8px;
      justify-content: flex-end;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 18px;
      border-radius: 9px;
      font-size: 12.5px;
      font-weight: 700;
      border: none;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-print { background: #0d9488; color: #fff; }
    .btn-print:hover { background: #0f766e; }
    .btn-back { background: #334155; color: #fff; }
    .btn-back:hover { background: #1e293b; }

    .receipt {
      max-width: 720px;
      margin: 0 auto;
      background: #fff;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 25px 60px rgba(0,0,0,.4);
    }
    .receipt-header {
      background: linear-gradient(135deg, #134e4a 0%, #0d9488 100%);
      padding: 12px 18px;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .school-info { display: flex; align-items: center; gap: 10px; }
    .school-logo {
      width: 36px; height: 36px;
      background: #fff;
      border-radius: 8px;
      padding: 3px;
      display: flex; align-items: center; justify-content: center;
      overflow: hidden;
    }
    .school-logo img { width: 100%; height: 100%; object-fit: contain; }
    .school-name { font-size: 12.5px; font-weight: 800; line-height: 1.2; }
    .school-sub { font-size: 9.5px; opacity: .85; margin-top: 1px; }
    .doc-title { text-align: right; }
    .doc-title h1 { font-size: 12.5px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; }
    .doc-title p { font-size: 10px; font-family: monospace; opacity: .9; margin-top: 1px; }

    .receipt-body { padding: 14px 18px; }
    .meta-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4px 18px;
      padding: 8px 12px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      margin-bottom: 10px;
      font-size: 10.5px;
      line-height: 1.3;
    }
    .meta-row { display: flex; justify-content: space-between; gap: 6px; }
    .meta-label { color: #64748b; }
    .meta-val { font-weight: 700; color: #0f172a; text-align: right; }

    table { width: 100%; border-collapse: collapse; font-size: 10px; line-height: 1.2; margin-bottom: 10px; }
    thead th {
      background: #f1f5f9;
      color: #475569;
      text-transform: uppercase;
      font-size: 8.5px;
      letter-spacing: .4px;
      padding: 4px 6px;
      text-align: left;
      border-bottom: 1.5px solid #cbd5e1;
    }
    tbody td {
      padding: 3.5px 6px;
      border-bottom: 1px solid #e2e8f0;
      vertical-align: middle;
    }
    .text-right { text-align: right; }
    .text-center { text-align: center; }

    .total-box {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #f0fdfa;
      border: 1.5px solid #99f6e4;
      border-radius: 8px;
      padding: 7px 12px;
      margin-bottom: 10px;
    }
    .total-label { font-size: 10.5px; font-weight: 700; color: #115e59; text-transform: uppercase; }
    .total-value { font-size: 14px; font-weight: 800; color: #0f766e; }

    .note-box {
      font-size: 9.5px;
      line-height: 1.3;
      color: #475569;
      background: #fffbeb;
      border: 1px solid #fde68a;
      border-radius: 6px;
      padding: 6px 10px;
      margin-bottom: 10px;
    }

    .sign-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
      text-align: center;
      font-size: 10px;
      margin-top: 8px;
    }
    .sign-space { height: 34px; }
    .sign-name { font-weight: 700; border-top: 1px solid #94a3b8; display: inline-block; padding-top: 3px; min-width: 140px; }

    @page {
      size: A4 portrait;
      margin: 8mm 10mm;
    }
    @media print {
      body { background: #fff; padding: 0; min-height: auto; }
      .controls { display: none !important; }
      .receipt {
        box-shadow: none;
        border-radius: 0;
        max-width: 100%;
        border: 1px solid #cbd5e1;
      }
      .receipt-header, thead th, .total-box, .meta-grid, .note-box {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      .receipt-header { padding: 8px 14px; }
      .receipt-body { padding: 10px 14px; }
      table { font-size: 9px; margin-bottom: 8px; }
      thead th { font-size: 8px; padding: 3px 5px; }
      tbody td { padding: 2.5px 5px; }
      .sign-space { height: 28px; }
    }
  </style>
</head>
<body>

  <div class="controls">
    <a href="{{ $pesanan->pendaftaran_id ? route('petugas.seragam.show', $pesanan->pendaftaran_id) : route('petugas.seragam.dashboard') }}" class="btn btn-back">
      <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <button onclick="window.print()" class="btn btn-print">
      <i class="fas fa-print"></i> Cetak Tanda Bukti
    </button>
  </div>

  <div class="receipt">
    <div class="receipt-header">
      <div class="school-info">
        <div class="school-logo">
          <img src="{{ $schoolSetting->logo_url }}" alt="Logo">
        </div>
        <div>
          <div class="school-name">{{ $schoolSetting->nama_sekolah ?? 'SMK Muhammadiyah 1 Bantul' }}</div>
          <div class="school-sub">Loket Pemesanan Seragam &amp; Atribut Sekolah</div>
        </div>
      </div>
      <div class="doc-title">
        <h1>Tanda Bukti Pemesanan</h1>
        <p>{{ $pesanan->kode_pemesanan }}</p>
      </div>
    </div>

    <div class="receipt-body">
      <div class="meta-grid">
        <div class="meta-row">
          <span class="meta-label">Nama Pemesan</span>
          <span class="meta-val">{{ $pesanan->nama_pemesan }}</span>
        </div>
        <div class="meta-row">
          <span class="meta-label">Tanggal Pesan</span>
          <span class="meta-val">{{ $pesanan->tanggal_pesan->format('d/m/Y') }}</span>
        </div>
        <div class="meta-row">
          <span class="meta-label">No. Pendaftaran</span>
          <span class="meta-val">{{ $pesanan->no_daftar ?? '-' }}</span>
        </div>
        <div class="meta-row">
          <span class="meta-label">Jurusan</span>
          <span class="meta-val">{{ $pesanan->jurusan ?? '-' }}</span>
        </div>
        <div class="meta-row">
          <span class="meta-label">No. HP</span>
          <span class="meta-val">{{ $pesanan->no_hp ?? '-' }}</span>
        </div>
        <div class="meta-row">
          <span class="meta-label">Status</span>
          <span class="meta-val" style="text-transform: uppercase;">{{ $pesanan->status }}</span>
        </div>
      </div>

      <table>
        <thead>
          <tr>
            <th style="width: 32px;">No</th>
            <th>Nama Barang</th>
            <th class="text-center">Varian</th>
            <th class="text-center">Ukuran</th>
            <th class="text-center">Qty</th>
            <th class="text-right">Harga</th>
            <th class="text-right">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pesanan->items as $idx => $item)
          <tr>
            <td>{{ $idx + 1 }}</td>
            <td style="font-weight: 600;">{{ $item->nama_item }}</td>
            <td class="text-center">{{ $item->varian ? ucfirst($item->varian) : '-' }}</td>
            <td class="text-center" style="font-weight: 700;">{{ $item->ukuran ?? '-' }}</td>
            <td class="text-center">{{ $item->qty }}</td>
            <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
            <td class="text-right" style="font-weight: 700;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div class="total-box">
        <span class="total-label">Total Pemesanan ({{ $pesanan->items->sum('qty') }} item)</span>
        <span class="total-value">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
      </div>

      <div class="meta-grid" style="margin-bottom: 10px;">
        <div class="meta-row">
          <span class="meta-label">Sudah Dibayar</span>
          <span class="meta-val" style="color: #059669;">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="meta-row">
          <span class="meta-label">Sisa Tagihan</span>
          <span class="meta-val" style="color: {{ $pesanan->sisa_bayar > 0 ? '#dc2626' : '#059669' }};">
            Rp {{ number_format($pesanan->sisa_bayar, 0, ',', '.') }}
          </span>
        </div>
        <div class="meta-row">
          <span class="meta-label">Status Pembayaran</span>
          <span class="meta-val" style="text-transform: uppercase;">
            {{ $pesanan->status_pembayaran === 'lunas' ? 'LUNAS' : ($pesanan->status_pembayaran === 'cicilan' ? 'CICILAN / DP' : 'BELUM BAYAR') }}
          </span>
        </div>
        <div class="meta-row">
          <span class="meta-label">Riwayat Bayar</span>
          <span class="meta-val">{{ $pesanan->pembayarans->count() }}x transaksi</span>
        </div>
      </div>

      @if($pesanan->catatan)
      <div class="note-box">
        <strong>Catatan:</strong> {{ $pesanan->catatan }}
      </div>
      @endif

      <div class="sign-grid">
        <div>
          <p>Pemesan / Orang Tua,</p>
          <div class="sign-space"></div>
          <span class="sign-name">{{ $pesanan->nama_pemesan }}</span>
        </div>
        <div>
          <p>Petugas Loket Seragam,</p>
          <div class="sign-space"></div>
          <span class="sign-name">{{ $pesanan->petugas }}</span>
        </div>
      </div>
    </div>
  </div>

</body>
</html>


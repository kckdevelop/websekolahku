<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="{{ $schoolSetting->favicon_url }}" type="image/png">
  <title>Nomor Antrian Anda - {{ $schoolSetting->nama_sekolah }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

  <div class="bg-white rounded-3xl shadow-xl max-w-md w-full p-8 text-center border border-slate-100">
    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <i class="fas fa-check-circle text-3xl"></i>
    </div>
    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $schoolSetting->nama_sekolah }}</p>
    <h1 class="text-xl font-bold text-slate-800 mt-1 mb-6">Nomor Antrian Anda</h1>

    <div class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-2xl p-6 mb-6 shadow-md">
      <p class="text-sm text-blue-100 mb-1">{{ $antrian->unit->unit }}</p>
      <p class="text-6xl font-extrabold tracking-tight my-2">{{ $antrian->nomor_antrian }}</p>
      <p class="text-xs text-blue-100">{{ $antrian->created_at->format('d/m/Y H:i') }} WIB</p>
    </div>

    <p class="text-sm text-slate-500 mb-6">Silakan menuju ruang tunggu. Nomor Anda akan segera dipanggil.</p>

    <div class="flex gap-3">
      <a href="{{ route('antrian.cetak', $antrian->id) }}" target="_blank"
        class="flex-1 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-sm transition flex items-center justify-center gap-2">
        <i class="fas fa-print"></i> Cetak Struk
      </a>
      <a href="{{ route('antrian.ambil') }}"
        class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm transition flex items-center justify-center gap-2">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>
  </div>

</body>
</html>


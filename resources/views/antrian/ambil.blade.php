<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="{{ $schoolSetting->favicon_url }}" type="image/png">
  <title>Ambil Antrian - {{ $schoolSetting->nama_sekolah }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen flex flex-col">

  <header class="bg-white border-b border-slate-200 px-6 py-4 shadow-sm">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
      <div class="flex items-center gap-3">
        <img src="{{ $schoolSetting->logo_url }}" alt="Logo" class="w-10 h-10 object-contain">
        <div>
          <h1 class="font-bold text-slate-800 text-base">{{ $schoolSetting->nama_sekolah }}</h1>
          <p class="text-xs text-slate-500">Kiosk Pengambilan Nomor Antrian PPDB</p>
        </div>
      </div>
      <a href="{{ route('antrian.display') }}" target="_blank" class="text-xs font-semibold text-blue-600 hover:underline">
        <i class="fas fa-tv mr-1"></i> Layar Display
      </a>
    </div>
  </header>

  <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-10">
    <div class="text-center mb-10">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-800 mb-2">Ambil Nomor Antrian</h2>
      <p class="text-slate-600">Silakan pilih unit layanan di bawah ini untuk mengambil nomor antrian Anda.</p>
    </div>

    @php
      $colors = [
        'from-blue-500 to-blue-700',
        'from-emerald-500 to-emerald-700',
        'from-indigo-500 to-indigo-700',
        'from-orange-500 to-orange-700',
        'from-rose-500 to-rose-700',
        'from-teal-500 to-teal-700',
      ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @forelse($units as $unit)
        @php $color = $colors[$unit->id % count($colors)]; @endphp
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-100 transform transition hover:-translate-y-1 hover:shadow-xl">
          <div class="bg-gradient-to-br {{ $color }} py-6 px-6 text-white text-center">
            <h3 class="text-2xl font-bold">{{ $unit->unit }}</h3>
            <p class="text-white/80 text-sm mt-1">Kode Unit: <strong>{{ $unit->kode_unit }}</strong></p>
          </div>
          <div class="p-6 text-center">
            <p class="text-slate-600 text-sm mb-6">
              Silakan ambil nomor antrian untuk layanan <strong>{{ $unit->unit }}</strong> dan tunggu panggilan di layar display.
            </p>
            <form action="{{ route('antrian.ambil.store') }}" method="POST">
              @csrf
              <input type="hidden" name="unit_id" value="{{ $unit->id }}">
              <button type="submit"
                class="w-full py-3.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl shadow transition flex items-center justify-center gap-2">
                <i class="fas fa-ticket-alt"></i> Ambil Antrian
              </button>
            </form>
          </div>
        </div>
      @empty
        <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-slate-100">
          <i class="fas fa-inbox text-5xl text-slate-300 mb-3"></i>
          <p class="text-slate-500">Belum ada unit layanan yang aktif saat ini.</p>
        </div>
      @endforelse
    </div>
  </main>
</body>
</html>


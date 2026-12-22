<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="{{ $schoolSetting->favicon_url }}" type="image/png">
  <title>Layar Antrian - {{ $schoolSetting->nama_sekolah }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    @keyframes zoomIn {
      0% { transform: scale(0.85); opacity: 0.4; }
      100% { transform: scale(1); opacity: 1; }
    }
    .animate-zoom { animation: zoomIn 0.6s ease-out; }
    .running-text {
      background: linear-gradient(90deg, #1e3a8a, #1e40af);
      color: white;
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      padding: 12px 0;
    }
    .running-text span {
      display: inline-block;
      padding-left: 100%;
      animation: marquee 35s linear infinite;
      font-size: 1.15rem;
    }
    @keyframes marquee {
      0% { transform: translateX(0); }
      100% { transform: translateX(-100%); }
    }
  </style>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col">

  {{-- Tombol Aktifkan Suara --}}
  <div class="fixed top-4 left-4 z-50">
    <button id="enableSound"
      class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-4 py-2 rounded-xl shadow-lg transition flex items-center gap-2 text-sm">
      <i class="fas fa-volume-up"></i> AKTIFKAN SUARA
    </button>
  </div>

  {{-- Header --}}
  <header class="bg-blue-700 text-white flex justify-between items-center px-6 py-4 shadow-md">
    <div class="flex items-center gap-3">
      <img src="{{ $schoolSetting->logo_url }}" alt="Logo" class="w-10 h-10 bg-white rounded-lg p-1 object-contain">
      <div>
        <h1 class="font-bold text-lg leading-tight">SISTEM ANTRIAN PPDB</h1>
        <p class="text-xs text-blue-100">{{ $schoolSetting->nama_sekolah }}</p>
      </div>
    </div>
    <div class="text-right">
      <span id="tanggal" class="font-medium text-sm block"></span>
      <span id="jam" class="text-2xl font-mono font-bold"></span>
    </div>
  </header>

  {{-- Main Content --}}
  <main class="flex-1 grid grid-cols-1 lg:grid-cols-3 gap-5 p-5">
    {{-- Kiri: Video --}}
    <div class="lg:col-span-2 flex justify-center items-center bg-slate-900 rounded-2xl overflow-hidden shadow-lg min-h-[340px]">
      @if($video && $video->is_active && ($video->embed_url || $video->video_path))
        @if($video->embed_url)
          <iframe src="{{ $video->embed_url }}" class="w-full h-full min-h-[380px]" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        @elseif($video->video_path)
          <video controls class="w-full h-full max-h-[540px]" controlsList="nodownload" autoplay muted loop>
            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/{{ pathinfo($video->video_path, PATHINFO_EXTENSION) }}">
          </video>
        @endif
      @else
        <div class="text-center text-slate-400 p-8">
          <i class="fas fa-school text-6xl mb-3 opacity-40"></i>
          <p class="text-lg font-semibold">{{ $schoolSetting->nama_sekolah }}</p>
          <p class="text-sm text-slate-500 mt-1">Layanan Informasi &amp; Antrian PPDB</p>
        </div>
      @endif
    </div>

    {{-- Kanan: Panggilan Terbaru + Daftar Antrian --}}
    <div class="flex flex-col gap-5">
      <div id="antrian-box"
        class="bg-gradient-to-br from-fuchsia-600 to-purple-700 text-white rounded-2xl shadow-xl flex flex-col items-center justify-center p-6 text-center relative overflow-hidden">
        <div class="bg-white/20 backdrop-blur-sm px-4 py-1.5 rounded-full text-xs font-bold mb-3 flex items-center gap-1.5">
          <i class="fas fa-bullhorn"></i> PANGGILAN TERBARU
        </div>
        <h3 id="unit" class="text-base font-semibold opacity-90">UNIT PELAYANAN</h3>
        <p id="nomorantrian"
          class="text-5xl font-extrabold my-4 bg-white/15 px-6 py-4 rounded-xl min-h-[84px] flex items-center justify-center w-full max-w-[240px]">
          -
        </p>
        <div id="loket">
          <span class="bg-white text-fuchsia-700 px-4 py-1 rounded-full font-bold text-sm">LOKET</span>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-lg p-4 flex-1">
        <h3 class="text-base font-bold text-slate-800 mb-3 text-center border-b border-slate-100 pb-2">Antrian Saat Ini</h3>
        <div id="antrian-list" class="space-y-2.5 max-h-72 overflow-y-auto px-1">
          @include('antrian.partials.list-display', ['antrianPerUnit' => $antrianPerUnit])
        </div>
      </div>
    </div>
  </main>

  {{-- Running Text --}}
  <div class="running-text">
    <span>
      @if($runningText && $runningText->is_active)
        {{ $runningText->text }}
      @else
        Selamat Datang di Layanan PPDB {{ $schoolSetting->nama_sekolah }} — Silakan ambil nomor antrian dan tunggu panggilan Anda.
      @endif
    </span>
  </div>

  <audio id="bell" src="{{ asset('sounds/bell.mp3') }}" preload="auto"></audio>

  <script>
    let soundEnabled = false;
    let lastSignal = null;

    document.getElementById('enableSound').addEventListener('click', function() {
      const bell = document.getElementById('bell');
      bell.volume = 0.05;
      bell.play().then(() => {
        bell.pause();
        bell.currentTime = 0;
        bell.volume = 1;
        soundEnabled = true;
        this.style.display = 'none';
      }).catch(() => {
        soundEnabled = true;
        this.style.display = 'none';
      });
    });

    function updateClock() {
      const now = new Date();
      document.getElementById('tanggal').innerText = now.toLocaleDateString('id-ID', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
      });
      document.getElementById('jam').innerText = now.toLocaleTimeString('id-ID', {
        hour: '2-digit', minute: '2-digit', second: '2-digit'
      });
    }
    setInterval(updateClock, 1000);
    updateClock();

    async function refreshAntrianList() {
      try {
        const res = await fetch("{{ route('antrian.display.list') }}");
        if (res.ok) {
          document.getElementById('antrian-list').innerHTML = await res.text();
        }
      } catch (e) {
        console.error('Gagal refresh list antrian:', e);
      }
    }

    async function cekAntrian() {
      try {
        const res = await fetch("{{ route('antrian.display.next') }}");
        const data = await res.json();

        if (data && data.id) {
          const signalKey = `${data.id}-${data.dipanggil_at}`;
          if (signalKey !== lastSignal) {
            lastSignal = signalKey;
            document.getElementById('nomorantrian').innerText = data.nomor_antrian || '-';
            document.getElementById('unit').innerText = data.unit?.unit || 'UNIT';
            document.getElementById('loket').innerHTML = `<span class="bg-white text-fuchsia-700 px-4 py-1 rounded-full font-bold text-sm">${data.loket?.nama_loket || 'LOKET'}</span>`;

            const box = document.getElementById('antrian-box');
            box.classList.remove('animate-zoom');
            void box.offsetWidth;
            box.classList.add('animate-zoom');

            refreshAntrianList();

            if (soundEnabled && data.nomor_antrian) {
              const bell = document.getElementById('bell');
              bell.currentTime = 0;
              bell.play().catch(() => {});

              setTimeout(() => {
                if ('speechSynthesis' in window) {
                  speechSynthesis.cancel();
                  const text = `Nomor antrian ${data.nomor_antrian}, menuju ${data.unit?.unit || 'loket'}, di ${data.loket?.nama_loket || 'loket'}`;
                  const utter = new SpeechSynthesisUtterance(text);
                  utter.lang = 'id-ID';
                  utter.rate = 0.9;
                  speechSynthesis.speak(utter);
                }
              }, 1800);
            }
          }
        }
      } catch (e) {
        console.error('Error polling antrian:', e);
      }
    }

    setInterval(refreshAntrianList, 15000);
    setInterval(cekAntrian, 4000);
    window.addEventListener('load', () => {
      refreshAntrianList();
      cekAntrian();
    });
  </script>
</body>
</html>


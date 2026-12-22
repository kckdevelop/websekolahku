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
    {{-- Kiri: Video Playlist --}}
    @php
      $playlist = $videos->map(function ($v) {
        if ($v->video_path) {
          return [
            'type' => 'file',
            'title' => $v->title ?: 'Video Display',
            'src' => asset('storage/' . $v->video_path),
          ];
        }
        $url = $v->embed_url ?? '';
        if (preg_match('~(?:youtube\.com/embed/|youtube\.com/watch\?v=|youtu\.be/|youtube\.com/shorts/)([A-Za-z0-9_-]{6,})~', $url, $m)) {
          return [
            'type' => 'youtube',
            'title' => $v->title ?: 'Video YouTube',
            'youtubeId' => $m[1],
          ];
        }
        return [
          'type' => 'embed',
          'title' => $v->title ?: 'Video Embed',
          'src' => $url,
        ];
      })->values();
    @endphp
    <div class="lg:col-span-2 flex justify-center items-center bg-slate-900 rounded-2xl overflow-hidden shadow-lg min-h-[380px] relative">
      @if($playlist->isNotEmpty())
        <div id="video-playlist-container" class="w-full aspect-video max-h-full bg-black relative flex items-center justify-center">
          <video id="local-video-player" class="w-full h-full object-contain hidden" controls controlsList="nodownload" autoplay muted playsinline></video>
          <div id="yt-video-wrapper" class="w-full h-full hidden">
            <div id="yt-video-player" class="w-full h-full"></div>
          </div>
          <iframe id="generic-embed-player" class="w-full h-full hidden" frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>

          {{-- Badge Info Video --}}
          <div class="absolute top-3 left-3 bg-black/60 backdrop-blur-sm text-white px-3 py-1.5 rounded-lg text-xs font-medium flex items-center gap-2 z-10">
            <i class="fas fa-film text-amber-400"></i>
            <span id="video-playlist-label">Memuat video...</span>
            @if($playlist->count() > 1)
              <button type="button" onclick="playNextVideo()" class="ml-2 px-2 py-0.5 bg-white/20 hover:bg-white/30 rounded text-[11px] font-semibold transition">
                Berikutnya <i class="fas fa-step-forward ml-0.5"></i>
              </button>
            @endif
          </div>
        </div>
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

  @if($playlist->isNotEmpty())
  <script>
    const videoPlaylist = @json($playlist);
    let currentVideoIndex = 0;
    let ytPlayer = null;
    let ytApiReady = false;
    let embedFallbackTimer = null;

    const localPlayer = document.getElementById('local-video-player');
    const ytWrapper = document.getElementById('yt-video-wrapper');
    const genericEmbed = document.getElementById('generic-embed-player');
    const labelEl = document.getElementById('video-playlist-label');

    function hideAllPlayers() {
      if (embedFallbackTimer) {
        clearTimeout(embedFallbackTimer);
        embedFallbackTimer = null;
      }
      if (localPlayer) {
        localPlayer.pause();
        localPlayer.classList.add('hidden');
      }
      if (ytWrapper) {
        ytWrapper.classList.add('hidden');
      }
      if (genericEmbed) {
        genericEmbed.src = '';
        genericEmbed.classList.add('hidden');
      }
    }

    window.playNextVideo = function() {
      if (!videoPlaylist.length) return;
      currentVideoIndex = (currentVideoIndex + 1) % videoPlaylist.length;
      playVideoAt(currentVideoIndex);
    };

    function playVideoAt(index) {
      if (!videoPlaylist.length) return;
      const item = videoPlaylist[index];
      hideAllPlayers();

      if (labelEl) {
        labelEl.textContent = `${index + 1} / ${videoPlaylist.length} • ${item.title}`;
      }

      if (item.type === 'file') {
        localPlayer.classList.remove('hidden');
        localPlayer.src = item.src;
        localPlayer.muted = true;
        localPlayer.play().catch(() => {});
      } else if (item.type === 'youtube') {
        ytWrapper.classList.remove('hidden');
        if (ytPlayer && typeof ytPlayer.loadVideoById === 'function') {
          ytPlayer.loadVideoById(item.youtubeId);
        } else if (ytApiReady && typeof YT !== 'undefined' && YT.Player) {
          createYtPlayer(item.youtubeId);
        } else {
          // Fallback jika YouTube IFrame API belum siap
          ytWrapper.classList.add('hidden');
          genericEmbed.classList.remove('hidden');
          genericEmbed.src = `https://www.youtube.com/embed/${item.youtubeId}?autoplay=1&mute=1&rel=0&playsinline=1`;
        }
      } else {
        genericEmbed.classList.remove('hidden');
        genericEmbed.src = item.src;
        if (videoPlaylist.length > 1) {
          embedFallbackTimer = setTimeout(playNextVideo, 60000);
        }
      }
    }

    function createYtPlayer(youtubeId) {
      ytPlayer = new YT.Player('yt-video-player', {
        width: '100%',
        height: '100%',
        videoId: youtubeId,
        playerVars: {
          autoplay: 1,
          mute: 1,
          rel: 0,
          modestbranding: 1,
          playsinline: 1,
          enablejsapi: 1,
          origin: window.location.origin
        },
        events: {
          onReady: (e) => e.target.playVideo(),
          onStateChange: (e) => {
            if (e.data === YT.PlayerState.ENDED) {
              playNextVideo();
            }
          },
          onError: () => {
            if (videoPlaylist.length > 1) {
              setTimeout(playNextVideo, 2000);
            }
          }
        }
      });
    }

    if (localPlayer) {
      localPlayer.addEventListener('ended', playNextVideo);
      localPlayer.addEventListener('error', () => {
        if (videoPlaylist.length > 1) {
          setTimeout(playNextVideo, 2000);
        }
      });
    }

    const hasYoutube = videoPlaylist.some(v => v.type === 'youtube');
    if (hasYoutube) {
      window.onYouTubeIframeAPIReady = function() {
        ytApiReady = true;
        const current = videoPlaylist[currentVideoIndex];
        if (current && current.type === 'youtube') {
          if (genericEmbed) {
            genericEmbed.src = '';
            genericEmbed.classList.add('hidden');
          }
          if (ytWrapper) ytWrapper.classList.remove('hidden');
          createYtPlayer(current.youtubeId);
        }
      };
      const tag = document.createElement('script');
      tag.src = 'https://www.youtube.com/iframe_api';
      document.head.appendChild(tag);
    }

    window.addEventListener('load', () => {
      playVideoAt(0);
    });
  </script>
  @endif
</body>
</html>


@extends('layouts.admin')
@section('title', 'Kirim Link Grup WhatsApp')
@section('subtitle', 'Atur kata-kata dan link grup WhatsApp, lalu kirim secara manual ke pendaftar')

@section('content')
<div class="space-y-6">

  {{-- ── STATUS KONFIGURASI FONNTE ── --}}
  @if(!$setting->isConfigured())
    <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800">
      <div class="w-9 h-9 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-exclamation-triangle text-amber-500 text-base"></i>
      </div>
      <div class="flex-1">
        <p class="font-semibold text-sm">Token Fonnte belum dikonfigurasi</p>
        <p class="text-xs text-amber-700 mt-0.5">Silakan atur Token Fonnte di menu <strong>Pengaturan WhatsApp</strong> agar pengiriman pesan dapat berjalan.</p>
      </div>
      <a href="{{ route('admin.nobox.edit') }}" class="px-3.5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold transition">
        Pengaturan WhatsApp
      </a>
    </div>
  @endif

  {{-- ── STATISTIK SINGKAT ── --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-users text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pendaftar</p>
        <p class="text-2xl font-extrabold text-slate-800">{{ $totalPendaftar }}</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-check-circle text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Sudah Terkirim</p>
        <p class="text-2xl font-extrabold text-green-600" id="statTerkirim">{{ $totalTerkirim }}</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-clock text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Belum Terkirim</p>
        <p class="text-2xl font-extrabold text-amber-600" id="statBelum">{{ $totalBelum }}</p>
      </div>
    </div>
  </div>

  {{-- ── FORM KATA-KATA & LINK GRUP WHATSAPP ── --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-4 bg-slate-50 flex items-center gap-2">
      <i class="fab fa-whatsapp text-green-500 text-lg"></i>
      <h3 class="font-bold text-slate-800">Pengaturan Pesan &amp; Link Grup WhatsApp</h3>
    </div>

    <form method="POST" action="{{ route('admin.wa-grup.template.update') }}" class="p-6 space-y-5">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div>
          <label for="grup_wa_pesan" class="block text-sm font-medium text-slate-700 mb-1.5">
            Kata-kata / Pesan <span class="text-red-500">*</span>
          </label>
          <textarea id="grup_wa_pesan" name="grup_wa_pesan" rows="5" required
            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition text-sm @error('grup_wa_pesan') border-red-400 @enderror"
            placeholder="Contoh: Assalamu'alaikum {nama} (No. Daftar: {no_daftar}), silakan bergabung ke grup WhatsApp resmi calon siswa melalui link berikut: {link}">{{ old('grup_wa_pesan', $setting->grup_wa_pesan) }}</textarea>
          <p class="text-xs text-slate-400 mt-1.5">
            Placeholder yang tersedia: <code class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{nama}</code>,
            <code class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{no_daftar}</code>,
            <code class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{link}</code>.
            Jika <code class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">{link}</code> tidak ditulis, link grup otomatis ditambahkan di akhir pesan.
          </p>
          @error('grup_wa_pesan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-4">
          <div>
            <label for="grup_wa_link" class="block text-sm font-medium text-slate-700 mb-1.5">
              Link Grup WhatsApp <span class="text-red-500">*</span>
            </label>
            <input type="url" id="grup_wa_link" name="grup_wa_link"
              value="{{ old('grup_wa_link', $setting->grup_wa_link) }}" required
              class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition text-sm @error('grup_wa_link') border-red-400 @enderror"
              placeholder="https://chat.whatsapp.com/XXXXXXXXXXXXXXXXXXXXXX">
            @error('grup_wa_link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-600 space-y-1">
            <p class="font-semibold text-slate-700 flex items-center gap-1.5">
              <i class="fas fa-info-circle text-primary"></i> Catatan Pengiriman Manual
            </p>
            <p>Simpan kata-kata dan link grup di atas, lalu klik tombol <strong>Kirim Manual</strong> pada masing-masing pendaftar di tabel bawah.</p>
          </div>
        </div>
      </div>

      <div class="pt-2 border-t border-slate-100 flex items-center gap-3">
        <button type="submit"
          class="inline-flex items-center gap-2 bg-primary hover:bg-secondary text-white font-semibold px-6 py-2.5 rounded-xl transition-all hover:shadow-lg hover:shadow-primary/30 text-sm">
          <i class="fas fa-save"></i> Simpan Kata-kata &amp; Link
        </button>
      </div>
    </form>
  </div>

  {{-- ── NOTIFIKASI AJAX ── --}}
  <div id="ajaxAlert" class="hidden px-5 py-3.5 rounded-2xl text-sm font-medium border"></div>

  {{-- ── DAFTAR PENDAFTAR ── --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="border-b border-slate-100 px-6 py-4 bg-slate-50 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
      <div class="flex items-center gap-2">
        <i class="fas fa-list text-primary"></i>
        <h3 class="font-bold text-slate-800">Daftar Pendaftar</h3>
      </div>

      {{-- Filter --}}
      <form method="GET" action="{{ route('admin.wa-grup.index') }}" class="flex flex-wrap items-center gap-2.5">
        <input type="text" name="search" value="{{ request('search') }}"
          placeholder="Cari nama / no. daftar / HP..."
          class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none w-56">

        <select name="gelombang" class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
          <option value="">Semua Gelombang</option>
          @foreach($gelombangs as $g)
            <option value="{{ $g->nama_gelombang }}" {{ request('gelombang') === $g->nama_gelombang ? 'selected' : '' }}>
              {{ $g->nama_gelombang }}
            </option>
          @endforeach
        </select>

        <select name="status_kirim" class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
          <option value="">Semua Status Kirim</option>
          <option value="belum" {{ request('status_kirim') === 'belum' ? 'selected' : '' }}>Belum Terkirim</option>
          <option value="terkirim" {{ request('status_kirim') === 'terkirim' ? 'selected' : '' }}>Sudah Terkirim</option>
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold transition">
          <i class="fas fa-filter mr-1"></i> Filter
        </button>

        @if(request()->hasAny(['search', 'gelombang', 'status_kirim']))
          <a href="{{ route('admin.wa-grup.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold transition">
            Reset
          </a>
        @endif
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-100">
          <tr>
            <th class="px-5 py-3.5 font-semibold w-12">No</th>
            <th class="px-5 py-3.5 font-semibold">No. Daftar</th>
            <th class="px-5 py-3.5 font-semibold">Nama Pendaftar</th>
            <th class="px-5 py-3.5 font-semibold">Gelombang</th>
            <th class="px-5 py-3.5 font-semibold">Nomor HP</th>
            <th class="px-5 py-3.5 font-semibold">Keterangan</th>
            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($pendaftarans as $index => $p)
            @php
              $noHp = trim((string) ($p->no_hp_siswa ?: $p->no_hp_ortu));
              $terkirim = !is_null($p->wa_grup_sent_at);
            @endphp
            <tr class="hover:bg-slate-50/70 transition" id="row-{{ $p->id }}">
              <td class="px-5 py-3.5 text-slate-500 font-medium">{{ $pendaftarans->firstItem() + $index }}</td>
              <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-700">{{ $p->no_daftar ?? '-' }}</td>
              <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $p->nama_lengkap }}</td>
              <td class="px-5 py-3.5 text-slate-600">{{ $p->gelombang ?? '-' }}</td>
              <td class="px-5 py-3.5 font-mono text-slate-700">
                @if($noHp)
                  {{ $noHp }}
                  @if(!$p->no_hp_siswa && $p->no_hp_ortu)
                    <span class="text-[11px] text-slate-400 font-sans ml-1">(Ortu)</span>
                  @endif
                @else
                  <span class="text-slate-400 italic font-sans">Tidak ada</span>
                @endif
              </td>
              <td class="px-5 py-3.5" id="status-cell-{{ $p->id }}" data-sent="{{ $terkirim ? '1' : '0' }}">
                @if($terkirim)
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                    <i class="fas fa-check-circle"></i> Terkirim
                  </span>
                  <div class="text-[11px] text-slate-400 mt-1">{{ $p->wa_grup_sent_at->format('d/m/Y H:i') }}</div>
                @else
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                    <i class="fas fa-clock"></i> Belum Terkirim
                  </span>
                @endif
              </td>
              <td class="px-5 py-3.5 text-right">
                <button type="button"
                  onclick="kirimWaGrup({{ $p->id }}, this)"
                  @disabled(empty($noHp))
                  class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition
                    {{ empty($noHp) ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : ($terkirim ? 'bg-slate-100 hover:bg-green-600 text-slate-700 hover:text-white' : 'bg-green-600 hover:bg-green-700 text-white shadow-sm') }}">
                  <i class="fab fa-whatsapp"></i>
                  <span>{{ $terkirim ? 'Kirim Ulang' : 'Kirim Manual' }}</span>
                </button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                <i class="fas fa-inbox text-2xl mb-2 block"></i>
                Belum ada data pendaftar yang sesuai.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($pendaftarans->hasPages())
      <div class="px-6 py-4 border-t border-slate-100">
        {{ $pendaftarans->links() }}
      </div>
    @endif
  </div>
</div>

<script>
async function kirimWaGrup(id, btn) {
  const pesan = document.getElementById('grup_wa_pesan').value.trim();
  const link  = document.getElementById('grup_wa_link').value.trim();
  const alertBox = document.getElementById('ajaxAlert');

  if (!pesan || !link) {
    showAlert(false, 'Harap isi kata-kata dan link grup WhatsApp terlebih dahulu.');
    return;
  }

  const originalHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Mengirim...</span>';

  try {
    const res = await fetch(`{{ url('admin/kirim-link-grup-wa') }}/${id}/kirim`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({
        grup_wa_pesan: pesan,
        grup_wa_link: link
      })
    });

    const data = await res.json();

    if (res.ok && data.success) {
      const statusCell = document.getElementById(`status-cell-${id}`);
      const wasSent = statusCell.dataset.sent === '1';

      statusCell.dataset.sent = '1';
      statusCell.innerHTML = `
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
          <i class="fas fa-check-circle"></i> Terkirim
        </span>
        <div class="text-[11px] text-slate-400 mt-1">${data.sent_at}</div>
      `;

      btn.className = 'inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition bg-slate-100 hover:bg-green-600 text-slate-700 hover:text-white';
      btn.innerHTML = '<i class="fab fa-whatsapp"></i><span>Kirim Ulang</span>';

      if (!wasSent) {
        const elTerkirim = document.getElementById('statTerkirim');
        const elBelum    = document.getElementById('statBelum');
        if (elTerkirim) elTerkirim.textContent = parseInt(elTerkirim.textContent || '0', 10) + 1;
        if (elBelum)    elBelum.textContent    = Math.max(0, parseInt(elBelum.textContent || '0', 10) - 1);
      }

      showAlert(true, data.message);
    } else {
      btn.innerHTML = originalHtml;
      showAlert(false, data.message || 'Gagal mengirim link grup WhatsApp.');
    }
  } catch (err) {
    btn.innerHTML = originalHtml;
    showAlert(false, 'Terjadi kesalahan jaringan saat mengirim pesan.');
  } finally {
    btn.disabled = false;
  }

  function showAlert(ok, msg) {
    alertBox.className = ok
      ? 'px-5 py-3.5 rounded-2xl text-sm font-medium border bg-green-50 border-green-200 text-green-800'
      : 'px-5 py-3.5 rounded-2xl text-sm font-medium border bg-red-50 border-red-200 text-red-800';
    alertBox.textContent = msg;
    alertBox.classList.remove('hidden');
  }
}
</script>
@endsection


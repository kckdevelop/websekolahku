@extends('layouts.admin')
@section('title', 'Kelola Antrian PPDB')
@section('subtitle', 'Pengelolaan unit layanan, loket, reset antrian, dan pengaturan layar display')

@section('content')
@php $activeTab = request('tab', 'unit'); @endphp

{{-- Ringkasan Hari Ini + Pintasan Display --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center gap-4">
    <div class="w-11 h-11 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
      <i class="fas fa-hourglass-half text-lg"></i>
    </div>
    <div>
      <p class="text-2xl font-bold text-slate-800">{{ $stats['waiting'] }}</p>
      <p class="text-xs text-slate-500">Menunggu Hari Ini</p>
    </div>
  </div>
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center gap-4">
    <div class="w-11 h-11 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center flex-shrink-0">
      <i class="fas fa-bullhorn text-lg"></i>
    </div>
    <div>
      <p class="text-2xl font-bold text-slate-800">{{ $stats['called'] }}</p>
      <p class="text-xs text-slate-500">Sedang Dipanggil</p>
    </div>
  </div>
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center gap-4">
    <div class="w-11 h-11 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0">
      <i class="fas fa-check-circle text-lg"></i>
    </div>
    <div>
      <p class="text-2xl font-bold text-slate-800">{{ $stats['done'] }}</p>
      <p class="text-xs text-slate-500">Selesai Diproses</p>
    </div>
  </div>
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 flex items-center gap-4">
    <div class="w-11 h-11 bg-rose-100 text-rose-600 rounded-xl flex items-center justify-center flex-shrink-0">
      <i class="fas fa-forward text-lg"></i>
    </div>
    <div>
      <p class="text-2xl font-bold text-slate-800">{{ $stats['skipped'] }}</p>
      <p class="text-xs text-slate-500">Dilewati</p>
    </div>
  </div>
</div>

{{-- Quick Actions Bar --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-6 flex flex-wrap items-center justify-between gap-3">
  <div class="flex flex-wrap gap-2">
    <button type="button" onclick="switchAntrianTab('unit')" id="tab-btn-unit"
      class="antrian-tab-btn px-4 py-2 rounded-xl text-xs font-semibold transition {{ $activeTab === 'unit' ? 'bg-orange-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
      <i class="fas fa-layer-group mr-1.5"></i> Unit Layanan ({{ $units->count() }})
    </button>
    <button type="button" onclick="switchAntrianTab('loket')" id="tab-btn-loket"
      class="antrian-tab-btn px-4 py-2 rounded-xl text-xs font-semibold transition {{ $activeTab === 'loket' ? 'bg-orange-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
      <i class="fas fa-desktop mr-1.5"></i> Loket ({{ $lokets->count() }})
    </button>
    <button type="button" onclick="switchAntrianTab('ketugasan')" id="tab-btn-ketugasan"
      class="antrian-tab-btn px-4 py-2 rounded-xl text-xs font-semibold transition {{ $activeTab === 'ketugasan' ? 'bg-orange-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
      <i class="fas fa-user-check mr-1.5"></i> Ketugasan Loket
    </button>
    <button type="button" onclick="switchAntrianTab('reset')" id="tab-btn-reset"
      class="antrian-tab-btn px-4 py-2 rounded-xl text-xs font-semibold transition {{ $activeTab === 'reset' ? 'bg-orange-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
      <i class="fas fa-sync-alt mr-1.5"></i> Reset Antrian
    </button>
    <button type="button" onclick="switchAntrianTab('display')" id="tab-btn-display"
      class="antrian-tab-btn px-4 py-2 rounded-xl text-xs font-semibold transition {{ $activeTab === 'display' ? 'bg-orange-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
      <i class="fas fa-tv mr-1.5"></i> Display &amp; Running Text
    </button>
  </div>

  <div class="flex flex-wrap gap-2">
    <a href="{{ route('antrian.ambil') }}" target="_blank"
      class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition">
      <i class="fas fa-ticket-alt"></i> Kiosk Ambil Antrian
    </a>
    <a href="{{ route('antrian.display') }}" target="_blank"
      class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition">
      <i class="fas fa-tv"></i> Layar Display TV
    </a>
    <a href="{{ route('admin.antrian.laporan') }}"
      class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl transition">
      <i class="fas fa-chart-bar"></i> Laporan Antrian
    </a>
  </div>
</div>

@if($errors->any())
  <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
    <ul class="list-disc pl-5 space-y-1">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

{{-- TAB 1: UNIT LAYANAN --}}
<div id="tab-panel-unit" class="antrian-tab-panel {{ $activeTab === 'unit' ? '' : 'hidden' }}">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form Tambah Unit --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
      <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
        <i class="fas fa-plus-circle text-orange-500"></i> Tambah Unit Layanan
      </h3>
      <form action="{{ route('admin.antrian.unit.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Unit</label>
          <input type="text" name="unit" required placeholder="Contoh: Pendaftaran PPDB"
            class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Unit (Huruf/Angka)</label>
          <input type="text" name="kode_unit" required maxlength="10" placeholder="Contoh: A atau PEN"
            class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl uppercase focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
          <select name="status" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="aktif">Aktif</option>
            <option value="non-aktif">Non-Aktif</option>
          </select>
        </div>
        <button type="submit" class="w-full py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl transition">
          <i class="fas fa-save mr-1"></i> Simpan Unit
        </button>
      </form>
    </div>

    {{-- Tabel Unit --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="text-sm font-bold text-slate-800">Daftar Unit Layanan</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
              <th class="px-5 py-3">Unit</th>
              <th class="px-5 py-3">Kode</th>
              <th class="px-5 py-3">Loket</th>
              <th class="px-5 py-3">Status</th>
              <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($units as $u)
              <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-semibold text-slate-800">{{ $u->unit }}</td>
                <td class="px-5 py-3">
                  <span class="px-2.5 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg">{{ $u->kode_unit }}</span>
                </td>
                <td class="px-5 py-3 text-slate-600">{{ $u->lokets_count }} loket</td>
                <td class="px-5 py-3">
                  <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $u->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ ucfirst($u->status) }}
                  </span>
                </td>
                <td class="px-5 py-3 text-right space-x-1">
                  <button type="button" onclick="openEditUnit({{ $u->id }}, '{{ addslashes($u->unit) }}', '{{ $u->kode_unit }}', '{{ $u->status }}')"
                    class="px-2.5 py-1.5 bg-amber-100 hover:bg-amber-200 text-amber-700 rounded-lg text-xs font-semibold">
                    <i class="fas fa-edit"></i>
                  </button>
                  <form action="{{ route('admin.antrian.unit.destroy', $u->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus unit ini beserta seluruh loket & antriannya?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2.5 py-1.5 bg-rose-100 hover:bg-rose-200 text-rose-700 rounded-lg text-xs font-semibold">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada unit layanan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- TAB 2: LOKET PELAYANAN --}}
<div id="tab-panel-loket" class="antrian-tab-panel {{ $activeTab === 'loket' ? '' : 'hidden' }}">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form Tambah Loket --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
      <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
        <i class="fas fa-plus-circle text-orange-500"></i> Tambah Loket
      </h3>
      <form action="{{ route('admin.antrian.loket.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Unit Layanan</label>
          <select name="unit_id" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="">-- Pilih Unit --</option>
            @foreach($units as $u)
              <option value="{{ $u->id }}">{{ $u->unit }} ({{ $u->kode_unit }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Loket</label>
          <input type="text" name="nama_loket" required placeholder="Contoh: Loket 1"
            class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Petugas Bertugas (Opsional)</label>
          <select name="user_id" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="">-- Umum / Belum Ditugaskan --</option>
            @foreach($petugasUsers as $pu)
              <option value="{{ $pu->id }}">{{ $pu->name }} ({{ $pu->role }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
          <select name="status" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="aktif">Aktif</option>
            <option value="non-aktif">Non-Aktif</option>
          </select>
        </div>
        <button type="submit" class="w-full py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl transition">
          <i class="fas fa-save mr-1"></i> Simpan Loket
        </button>
      </form>
    </div>

    {{-- Tabel Loket --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="text-sm font-bold text-slate-800">Daftar Loket Pelayanan</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
              <th class="px-5 py-3">Nama Loket</th>
              <th class="px-5 py-3">Unit Layanan</th>
              <th class="px-5 py-3">Petugas Bertugas</th>
              <th class="px-5 py-3">Status</th>
              <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($lokets as $l)
              <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-semibold text-slate-800">{{ $l->nama_loket }}</td>
                <td class="px-5 py-3 text-slate-600">{{ $l->unit?->unit ?? '-' }} ({{ $l->unit?->kode_unit ?? '-' }})</td>
                <td class="px-5 py-3">
                  @if($l->user)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-lg">
                      <i class="fas fa-user text-[10px]"></i> {{ $l->user->name }}
                    </span>
                  @else
                    <span class="text-xs text-slate-400 italic">Umum / Belum ditugaskan</span>
                  @endif
                </td>
                <td class="px-5 py-3">
                  <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $l->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ ucfirst($l->status) }}
                  </span>
                </td>
                <td class="px-5 py-3 text-right space-x-1">
                  <button type="button" onclick="openEditLoket({{ $l->id }}, {{ $l->unit_id }}, '{{ addslashes($l->nama_loket) }}', '{{ $l->status }}', '{{ $l->user_id ?? '' }}')"
                    class="px-2.5 py-1.5 bg-amber-100 hover:bg-amber-200 text-amber-700 rounded-lg text-xs font-semibold">
                    <i class="fas fa-edit"></i>
                  </button>
                  <form action="{{ route('admin.antrian.loket.destroy', $l->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus loket ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2.5 py-1.5 bg-rose-100 hover:bg-rose-200 text-rose-700 rounded-lg text-xs font-semibold">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada loket pelayanan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- TAB 2B: KETUGASAN LOKET --}}
<div id="tab-panel-ketugasan" class="antrian-tab-panel {{ $activeTab === 'ketugasan' ? '' : 'hidden' }}">
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
          <i class="fas fa-user-check text-orange-500"></i> Pengaturan Ketugasan Petugas Loket
        </h3>
        <p class="text-xs text-slate-500 mt-0.5">
          Atur petugas yang bertugas di masing-masing loket agar setiap petugas memiliki sesi loket sendiri dan tidak bentrok.
        </p>
      </div>
    </div>

    <form action="{{ route('admin.antrian.ketugasan.update') }}" method="POST">
      @csrf
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
              <th class="px-6 py-3">Loket</th>
              <th class="px-6 py-3">Unit Layanan</th>
              <th class="px-6 py-3">Status Loket</th>
              <th class="px-6 py-3">Petugas Bertugas</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($lokets as $l)
              <tr class="hover:bg-slate-50">
                <td class="px-6 py-3.5 font-semibold text-slate-800">{{ $l->nama_loket }}</td>
                <td class="px-6 py-3.5 text-slate-600">{{ $l->unit?->unit ?? '-' }} ({{ $l->unit?->kode_unit ?? '-' }})</td>
                <td class="px-6 py-3.5">
                  <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $l->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ ucfirst($l->status) }}
                  </span>
                </td>
                <td class="px-6 py-3.5">
                  <select name="assignments[{{ $l->id }}]"
                    class="w-full max-w-xs px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
                    <option value="">-- Umum / Belum Ditugaskan --</option>
                    @foreach($petugasUsers as $pu)
                      <option value="{{ $pu->id }}" {{ (int) $l->user_id === (int) $pu->id ? 'selected' : '' }}>
                        {{ $pu->name }} ({{ $pu->email }}) - {{ $pu->role }}
                      </option>
                    @endforeach
                  </select>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada loket pelayanan. Tambahkan loket terlebih dahulu pada tab Loket.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($lokets->isNotEmpty())
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-4">
          <p class="text-xs text-slate-500">
            <i class="fas fa-info-circle text-blue-500 mr-1"></i>
            Petugas yang ditugaskan hanya akan memanggil antrian di loket tugasnya masing-masing.
          </p>
          <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl transition shadow-sm">
            <i class="fas fa-save mr-1.5"></i> Simpan Ketugasan Loket
          </button>
        </div>
      @endif
    </form>
  </div>
</div>

{{-- TAB 3: RESET ANTRIAN --}}
<div id="tab-panel-reset" class="antrian-tab-panel {{ $activeTab === 'reset' ? '' : 'hidden' }}">
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
      <h3 class="text-sm font-bold text-slate-800">Reset Antrian Per Unit</h3>
      <p class="text-xs text-slate-500 mt-0.5">Mengosongkan seluruh nomor antrian aktif/menunggu pada unit tertentu.</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
          <tr>
            <th class="px-6 py-3">Unit Layanan</th>
            <th class="px-6 py-3">Kode</th>
            <th class="px-6 py-3">Menunggu Hari Ini</th>
            <th class="px-6 py-3">Total Data Antrian</th>
            <th class="px-6 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($units as $u)
            <tr class="hover:bg-slate-50">
              <td class="px-6 py-3.5 font-semibold text-slate-800">{{ $u->unit }}</td>
              <td class="px-6 py-3.5">
                <span class="px-2.5 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg">{{ $u->kode_unit }}</span>
              </td>
              <td class="px-6 py-3.5 text-slate-600">{{ $u->waiting_count }}</td>
              <td class="px-6 py-3.5 text-slate-600">{{ $u->total_all_count }}</td>
              <td class="px-6 py-3.5 text-right">
                <form action="{{ route('admin.antrian.reset', $u->id) }}" method="POST" class="inline"
                  onsubmit="return confirm('Yakin ingin mereset seluruh antrian di unit {{ addslashes($u->unit) }}?')">
                  @csrf
                  <button type="submit" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg transition">
                    <i class="fas fa-ban mr-1"></i> Reset Antrian
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada unit layanan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- TAB 4: DISPLAY & RUNNING TEXT --}}
<div id="tab-panel-display" class="antrian-tab-panel {{ $activeTab === 'display' ? '' : 'hidden' }}">
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Running Text --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
      <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
        <i class="fas fa-scroll text-orange-500"></i> Pengaturan Running Text Display
      </h3>
      <form action="{{ route('admin.antrian.running-text.update') }}" method="POST" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Teks Berjalan</label>
          <textarea name="text" rows="4" required maxlength="500"
            class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400"
            placeholder="Selamat datang di PPDB SMK...">{{ old('text', $runningText->text) }}</textarea>
        </div>
        <label class="flex items-center gap-2.5 cursor-pointer">
          <input type="checkbox" name="is_active" value="1" {{ $runningText->is_active ? 'checked' : '' }}
            class="w-4 h-4 text-orange-500 rounded border-slate-300 focus:ring-orange-400">
          <span class="text-sm text-slate-700 font-medium">Aktifkan Running Text di Layar Display</span>
        </label>
        <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl transition">
          <i class="fas fa-save mr-1"></i> Simpan Running Text
        </button>
      </form>
    </div>

    {{-- Video Display (Playlist Multi-Video) --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
      <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
        <i class="fas fa-video text-orange-500"></i> Tambah Video ke Playlist Display
      </h3>
      <form action="{{ route('admin.antrian.video.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Judul Video</label>
          <input type="text" name="title" placeholder="Contoh: Video Profil Sekolah"
            class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>
        @if($galeriVideos->isNotEmpty())
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih dari Galeri Video Sekolah (Opsional)</label>
          <select name="galeri_video_id" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="">-- Tidak memilih dari galeri --</option>
            @foreach($galeriVideos as $gv)
              <option value="{{ $gv->id }}">{{ $gv->judul }} ({{ $gv->kategori }})</option>
            @endforeach
          </select>
        </div>
        @endif
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Atau Link YouTube / Embed URL</label>
          <input type="url" name="embed_url" placeholder="https://www.youtube.com/watch?v=..."
            class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Atau Upload File Video (MP4/MOV/WEBM)</label>
          <input type="file" name="video_file" accept="video/mp4,video/mov,video/avi,video/wmv,video/webm"
            class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-slate-100 file:text-slate-700 file:font-semibold hover:file:bg-slate-200">
        </div>
        <label class="flex items-center gap-2.5 cursor-pointer">
          <input type="checkbox" name="is_active" value="1" checked
            class="w-4 h-4 text-orange-500 rounded border-slate-300 focus:ring-orange-400">
          <span class="text-sm text-slate-700 font-medium">Aktifkan Video di Layar Display</span>
        </label>
        <button type="submit" class="px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl transition">
          <i class="fas fa-plus mr-1"></i> Tambah ke Playlist
        </button>
      </form>
    </div>
  </div>

  {{-- Daftar Video Playlist --}}
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-6">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h3 class="text-sm font-bold text-slate-800">Daftar Playlist Video Display ({{ $videos->count() }})</h3>
        <p class="text-xs text-slate-500 mt-0.5">Semua video berstatus <strong>Aktif</strong> akan diputar berurutan secara otomatis di Layar Display TV.</p>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
          <tr>
            <th class="px-5 py-3">Urutan</th>
            <th class="px-5 py-3">Judul Video</th>
            <th class="px-5 py-3">Sumber</th>
            <th class="px-5 py-3">Status</th>
            <th class="px-5 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($videos as $v)
            <tr class="hover:bg-slate-50">
              <td class="px-5 py-3 font-semibold text-slate-500">#{{ $loop->iteration }}</td>
              <td class="px-5 py-3 font-semibold text-slate-800">{{ $v->title ?: 'Video Display' }}</td>
              <td class="px-5 py-3 text-xs text-slate-600">
                @if($v->video_path)
                  <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg font-medium">
                    <i class="fas fa-file-video mr-1"></i> {{ basename($v->video_path) }}
                  </span>
                @elseif($v->embed_url)
                  <span class="px-2.5 py-1 bg-rose-50 text-rose-700 rounded-lg font-medium">
                    <i class="fab fa-youtube mr-1"></i> {{ \Illuminate\Support\Str::limit($v->embed_url, 45) }}
                  </span>
                @endif
              </td>
              <td class="px-5 py-3">
                <form action="{{ route('admin.antrian.video.toggle', $v->id) }}" method="POST" class="inline">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="px-3 py-1 text-xs font-semibold rounded-full transition {{ $v->is_active ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                    {{ $v->is_active ? 'Aktif' : 'Non-Aktif' }}
                  </button>
                </form>
              </td>
              <td class="px-5 py-3 text-right">
                <form action="{{ route('admin.antrian.video.destroy', $v->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus video ini dari playlist display?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="px-2.5 py-1.5 bg-rose-100 hover:bg-rose-200 text-rose-700 rounded-lg text-xs font-semibold">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada video di playlist display.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Edit Unit --}}
<div id="editUnitModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
    <h3 class="text-base font-bold text-slate-800 mb-4">Edit Unit Layanan</h3>
    <form id="editUnitForm" method="POST" class="space-y-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Unit</label>
        <input type="text" name="unit" id="edit_unit_name" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Unit</label>
        <input type="text" name="kode_unit" id="edit_unit_kode" required maxlength="10" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl uppercase">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
        <select name="status" id="edit_unit_status" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl">
          <option value="aktif">Aktif</option>
          <option value="non-aktif">Non-Aktif</option>
        </select>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeModal('editUnitModal')" class="px-4 py-2 bg-slate-100 text-slate-600 text-sm rounded-xl">Batal</button>
        <button type="submit" class="px-4 py-2 bg-orange-500 text-white text-sm font-semibold rounded-xl">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Edit Loket --}}
<div id="editLoketModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
    <h3 class="text-base font-bold text-slate-800 mb-4">Edit Loket</h3>
    <form id="editLoketForm" method="POST" class="space-y-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Unit Layanan</label>
        <select name="unit_id" id="edit_loket_unit_id" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl">
          @foreach($units as $u)
            <option value="{{ $u->id }}">{{ $u->unit }} ({{ $u->kode_unit }})</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Loket</label>
        <input type="text" name="nama_loket" id="edit_loket_name" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Petugas Bertugas (Opsional)</label>
        <select name="user_id" id="edit_loket_user_id" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl">
          <option value="">-- Umum / Belum Ditugaskan --</option>
          @foreach($petugasUsers as $pu)
            <option value="{{ $pu->id }}">{{ $pu->name }} ({{ $pu->role }})</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
        <select name="status" id="edit_loket_status" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl">
          <option value="aktif">Aktif</option>
          <option value="non-aktif">Non-Aktif</option>
        </select>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeModal('editLoketModal')" class="px-4 py-2 bg-slate-100 text-slate-600 text-sm rounded-xl">Batal</button>
        <button type="submit" class="px-4 py-2 bg-orange-500 text-white text-sm font-semibold rounded-xl">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function switchAntrianTab(tab) {
    document.querySelectorAll('.antrian-tab-panel').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.antrian-tab-btn').forEach(btn => {
      btn.classList.remove('bg-orange-500', 'text-white', 'shadow-sm');
      btn.classList.add('bg-slate-100', 'text-slate-600');
    });

    document.getElementById('tab-panel-' + tab).classList.remove('hidden');
    const activeBtn = document.getElementById('tab-btn-' + tab);
    activeBtn.classList.remove('bg-slate-100', 'text-slate-600');
    activeBtn.classList.add('bg-orange-500', 'text-white', 'shadow-sm');

    const url = new URL(window.location);
    url.searchParams.set('tab', tab);
    window.history.replaceState({}, '', url);
  }

  function openEditUnit(id, unit, kode, status) {
    document.getElementById('editUnitForm').action = "{{ url('admin/antrian/unit') }}/" + id;
    document.getElementById('edit_unit_name').value = unit;
    document.getElementById('edit_unit_kode').value = kode;
    document.getElementById('edit_unit_status').value = status;
    const modal = document.getElementById('editUnitModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function openEditLoket(id, unitId, nama, status, userId = '') {
    document.getElementById('editLoketForm').action = "{{ url('admin/antrian/loket') }}/" + id;
    document.getElementById('edit_loket_unit_id').value = unitId;
    document.getElementById('edit_loket_name').value = nama;
    document.getElementById('edit_loket_status').value = status;
    document.getElementById('edit_loket_user_id').value = userId || '';
    const modal = document.getElementById('editLoketModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeModal(id) {
    const modal = document.getElementById(id);
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
@endsection


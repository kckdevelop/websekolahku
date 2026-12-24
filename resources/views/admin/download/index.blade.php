@extends('layouts.admin')
@section('title', 'Download Data Pendaftaran')
@section('subtitle', 'Pilih data yang ingin diunduh, pratinjau tabel, lalu download Excel')

@section('content')
<style>
/* ========== BASE ========== */
.dl-wrap { display:flex; gap:24px; align-items:flex-start; }
.dl-sidebar { width:320px; flex-shrink:0; display:flex; flex-direction:column; gap:16px; }
.dl-main    { flex:1; min-width:0; display:flex; flex-direction:column; gap:16px; }

.card {
  background:#0f172a;
  border:1px solid rgba(255,255,255,0.06);
  border-radius:16px;
  padding:22px 24px;
}

.card-title {
  color:#f1f5f9; font-size:14px; font-weight:700;
  display:flex; align-items:center; gap:8px; margin:0 0 16px;
}
.card-title i { color:#f97316; font-size:12px; }

/* ========== FILTER ========== */
.filter-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.fl-label {
  display:block; color:#64748b; font-size:11px; font-weight:600;
  text-transform:uppercase; letter-spacing:.05em; margin-bottom:6px;
}
.fl-select {
  width:100%; background:#1e293b; border:1px solid rgba(255,255,255,0.08);
  border-radius:8px; padding:9px 12px; color:#e2e8f0; font-size:13px;
  outline:none; transition:border-color .2s;
}
.fl-select:focus { border-color:#f97316; }

/* ========== GROUP CHECKLIST ========== */
.group-grid { display:flex; flex-direction:column; gap:8px; }

.group-item {
  display:flex; align-items:center; gap:10px;
  background:#1e293b; border:1.5px solid rgba(255,255,255,0.06);
  border-radius:10px; padding:10px 12px; cursor:pointer;
  transition:all .2s; user-select:none;
}
.group-item:hover { border-color:rgba(249,115,22,0.3); background:#263146; }
.group-item.checked { border-color:rgba(249,115,22,0.5); background:rgba(249,115,22,0.07); }

.group-check {
  width:18px; height:18px; border-radius:5px;
  border:2px solid rgba(255,255,255,0.2);
  display:flex; align-items:center; justify-content:center;
  flex-shrink:0; transition:all .2s;
  background:transparent;
}
.group-item.checked .group-check {
  background:#f97316; border-color:#f97316;
}
.group-check i { color:#fff; font-size:9px; display:none; }
.group-item.checked .group-check i { display:block; }

.group-icon {
  width:30px; height:30px; border-radius:7px;
  display:flex; align-items:center; justify-content:center;
  flex-shrink:0;
}
.group-info { flex:1; min-width:0; }
.group-name { color:#e2e8f0; font-size:13px; font-weight:600; }
.group-count { color:#64748b; font-size:11px; margin-top:1px; }

/* Toggle all */
.toggle-all {
  display:flex; align-items:center; justify-content:space-between;
  margin-bottom:10px;
}
.toggle-all span { color:#94a3b8; font-size:12px; }
.toggle-btn {
  background:none; border:1px solid rgba(249,115,22,0.3);
  color:#f97316; font-size:11px; font-weight:600;
  border-radius:6px; padding:4px 10px; cursor:pointer;
  transition:all .15s;
}
.toggle-btn:hover { background:rgba(249,115,22,0.1); }

/* ========== STATS ========== */
.stat-row { display:flex; gap:10px; }
.stat-box {
  flex:1; background:#1e293b; border-radius:10px;
  padding:12px 14px; text-align:center; border:1px solid rgba(255,255,255,0.05);
}
.stat-num { color:#f1f5f9; font-size:20px; font-weight:800; }
.stat-lbl { color:#64748b; font-size:10px; text-transform:uppercase; letter-spacing:.05em; margin-top:2px; }

/* ========== COL COUNT BADGE ========== */
.col-badge {
  background:rgba(249,115,22,0.1); border:1px solid rgba(249,115,22,0.2);
  color:#f97316; font-size:11px; font-weight:700;
  border-radius:20px; padding:2px 8px;
}

/* ========== PREVIEW TABLE ========== */
.preview-wrap {
  width:100%;
  max-width:100%;
  overflow-x:auto;
  overflow-y:auto;
  border-radius:10px;
  border:1px solid rgba(255,255,255,0.07);
  max-height:420px;
}
.preview-table {
  width:100%; border-collapse:collapse;
  font-size:12px; white-space:nowrap;
}
.preview-table thead th {
  background:#1e293b; color:#94a3b8; font-size:10px;
  font-weight:700; text-transform:uppercase; letter-spacing:.05em;
  padding:9px 12px; border-bottom:1px solid rgba(255,255,255,0.07);
  position:sticky; top:0; z-index:2;
}
.preview-table thead th:first-child {
  position:sticky; left:0; z-index:3; background:#1e293b;
}
.preview-table tbody td {
  padding:8px 12px; border-bottom:1px solid rgba(255,255,255,0.04);
  color:#cbd5e1; vertical-align:top; max-width:160px;
  overflow:hidden; text-overflow:ellipsis;
}
.preview-table tbody tr:hover td { background:rgba(249,115,22,0.04); }
.preview-table tbody td:first-child {
  position:sticky; left:0; background:#0f172a; z-index:1;
  font-weight:700; color:#f97316;
}
.preview-table tbody tr:hover td:first-child { background:#111c2e; }

.group-sep-th {
  background:rgba(249,115,22,0.08) !important;
  color:#f97316 !important; font-size:10px !important;
  text-transform:uppercase !important; padding:6px 12px !important;
  letter-spacing:.05em; border-top:1px solid rgba(249,115,22,0.15) !important;
}

/* Empty preview */
.preview-empty {
  text-align:center; padding:48px 24px; color:#475569;
}
.preview-empty i { font-size:32px; margin-bottom:12px; display:block; }

/* ========== DOWNLOAD BTN ========== */
.dl-btn {
  display:inline-flex; align-items:center; gap:10px;
  background:linear-gradient(135deg,#16a34a,#22c55e);
  color:#fff; border:none; border-radius:10px;
  padding:13px 32px; font-size:14px; font-weight:700;
  cursor:pointer; transition:all .2s;
  box-shadow:0 4px 16px rgba(34,197,94,.3);
  width:100%; justify-content:center;
}
.dl-btn:hover { transform:translateY(-1px); box-shadow:0 6px 24px rgba(34,197,94,.4); }
.dl-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; }

.preview-btn {
  display:inline-flex; align-items:center; gap:8px;
  background:#1e293b; border:1px solid rgba(255,255,255,0.1);
  color:#94a3b8; border-radius:8px; padding:8px 18px;
  font-size:13px; font-weight:600; cursor:pointer;
  transition:all .2s; width:100%; justify-content:center;
}
.preview-btn:hover { border-color:#f97316; color:#f97316; }

/* ========== RESPONSIVE ========== */
@media(max-width:900px){
  .dl-wrap { flex-direction:column; }
  .dl-sidebar { width:100%; }
  .filter-grid { grid-template-columns:1fr; }
}
</style>

<form id="dlForm" method="GET" action="{{ route('admin.download.pendaftaran.excel') }}">

<div class="dl-wrap">

  {{-- ===== LEFT SIDEBAR ===== --}}
  <div class="dl-sidebar">

    {{-- Filter --}}
    <div class="card">
      <p class="card-title"><i class="fas fa-filter"></i> Filter Data</p>
      <div class="filter-grid">
        <div>
          <label class="fl-label">Gelombang</label>
          <select name="gelombang" class="fl-select" id="selGelombang">
            <option value="">Semua Gelombang</option>
            @foreach($gelombangs as $g)
              <option value="{{ $g->nama_gelombang }}" {{ request('gelombang') === $g->nama_gelombang ? 'selected' : '' }}>
                {{ $g->nama_gelombang }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="fl-label">Status</label>
          <select name="status" class="fl-select" id="selStatus">
            <option value="">Semua Status</option>
            <option value="pending"     {{ request('status') === 'pending'     ? 'selected' : '' }}>Pending</option>
            <option value="verifikasi"  {{ request('status') === 'verifikasi'  ? 'selected' : '' }}>Verifikasi</option>
            <option value="diterima"    {{ request('status') === 'diterima'    ? 'selected' : '' }}>Diterima</option>
            <option value="ditolak"     {{ request('status') === 'ditolak'     ? 'selected' : '' }}>Ditolak</option>
          </select>
        </div>
      </div>
      <button type="button" id="btnApplyFilter" class="preview-btn" style="margin-top:12px;">
        <i class="fas fa-sync-alt"></i> Terapkan Filter & Pratinjau
      </button>
    </div>

    {{-- Stats --}}
    <div class="card" style="padding:16px 20px;">
      <div class="stat-row">
        <div class="stat-box">
          <div class="stat-num">{{ $totalPendaftar }}</div>
          <div class="stat-lbl">Total</div>
        </div>
        <div class="stat-box" id="statFiltered">
          <div class="stat-num" id="statFilteredNum">{{ $totalFiltered }}</div>
          <div class="stat-lbl">Terfilter</div>
        </div>
        <div class="stat-box">
          <div class="stat-num" id="statColNum">0</div>
          <div class="stat-lbl">Kolom</div>
        </div>
      </div>
    </div>

    {{-- Column group checklist --}}
    <div class="card">
      <p class="card-title" style="margin-bottom:8px;"><i class="fas fa-check-square"></i> Pilih Grup Kolom</p>
      <div class="toggle-all">
        <span id="selectedInfo">Semua terpilih</span>
        <button type="button" class="toggle-btn" id="btnToggleAll">Batal Semua</button>
      </div>
      <div class="group-grid" id="groupGrid">
        @foreach($groups as $gid => $group)
          @php $colCount = count($group['cols']); $isChecked = in_array($gid, $selectedGroups); @endphp
          <label class="group-item {{ $isChecked ? 'checked' : '' }}"
                 data-group="{{ $gid }}" data-count="{{ $colCount }}">
            <input type="checkbox" name="groups[]" value="{{ $gid }}"
                   {{ $isChecked ? 'checked' : '' }}
                   style="position:absolute;opacity:0;width:0;height:0;">
            <div class="group-check"><i class="fas fa-check"></i></div>
            <div class="group-icon" style="background:{{ $group['color'] }}18;">
              <i class="{{ $group['icon'] }}" style="color:{{ $group['color'] }}; font-size:13px;"></i>
            </div>
            <div class="group-info">
              <div class="group-name">{{ $group['label'] }}</div>
              <div class="group-count">{{ $colCount }} kolom</div>
            </div>
          </label>
        @endforeach
      </div>
    </div>

    {{-- Download Button --}}
    <button type="submit" class="dl-btn" id="btnDownload">
      <i class="fas fa-file-excel"></i>
      Download Excel
    </button>

  </div>{{-- /sidebar --}}

  {{-- ===== RIGHT MAIN AREA ===== --}}
  <div class="dl-main">

    {{-- Preview Header --}}
    <div class="card" style="padding:16px 20px;">
      <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
        <div>
          <p class="card-title" style="margin:0;">
            <i class="fas fa-table"></i> Pratinjau Data
            <span class="col-badge" id="colBadge">+1 kolom No</span>
          </p>
          <p style="color:#64748b; font-size:12px; margin:4px 0 0;">
            Menampilkan <strong style="color:#94a3b8;" id="previewCount">{{ $previewRows->count() }}</strong>
            dari <strong style="color:#94a3b8;" id="totalCount">{{ $totalFiltered }}</strong> data.
            Kolom <em>No</em> selalu disertakan.
          </p>
        </div>
        <div style="display:flex; align-items:center; gap:8px;">
          <span style="color:#64748b; font-size:12px;"><i class="fas fa-arrows-alt-h" style="margin-right:4px;"></i>Geser untuk melihat semua kolom</span>
        </div>
      </div>
    </div>

    {{-- Preview Table --}}
    <div class="card" style="padding:0; overflow:hidden;">
      <div class="preview-wrap" id="previewWrap">
        @if($previewRows->isEmpty())
          <div class="preview-empty">
            <i class="fas fa-inbox"></i>
            Tidak ada data yang cocok dengan filter.
          </div>
        @else
          <table class="preview-table" id="previewTable">
            <thead id="previewHead">
              <tr>
                <th>No</th>
                @foreach($groups as $gid => $group)
                  @if(in_array($gid, $selectedGroups))
                    @foreach(array_keys($group['cols']) as $colName)
                      <th>{{ $colName }}</th>
                    @endforeach
                  @endif
                @endforeach
              </tr>
            </thead>
            <tbody id="previewBody">
              @foreach($previewRows as $i => $p)
                @php
                  $allCells = [];
                  foreach ($groups as $gid => $group) {
                      $allCells[$gid] = array_values(array_map(fn($fn) => (string) $fn($p), $group['cols']));
                  }
                @endphp
                <tr data-row="{{ $i + 1 }}"
                    data-cells="{{ json_encode($allCells) }}"
                    class="preview-data-row">
                  <td>{{ $i + 1 }}</td>
                  @foreach($groups as $gid => $group)
                    @if(in_array($gid, $selectedGroups))
                      @foreach($allCells[$gid] as $cell)
                        <td title="{{ $cell }}">{{ Str::limit($cell, 30) }}</td>
                      @endforeach
                    @endif
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          </table>
          <div class="preview-empty" id="previewEmptyState" style="display:none;">
            <i class="fas fa-table" style="color:#1e293b;"></i>
            Pilih minimal satu grup kolom untuk melihat pratinjau.
          </div>
        @endif
      </div>

      {{-- More data note --}}
      @if($totalFiltered > 10)
      <div style="padding:12px 18px; border-top:1px solid rgba(255,255,255,0.05); display:flex; align-items:center; gap:8px;">
        <i class="fas fa-info-circle" style="color:#f97316; font-size:12px;"></i>
        <span style="color:#64748b; font-size:12px;">Pratinjau hanya menampilkan 10 baris pertama. File Excel akan memuat semua <strong style="color:#94a3b8;" id="totalNote">{{ $totalFiltered }}</strong> data.</span>
      </div>
      @endif
    </div>

  </div>{{-- /main --}}
</div>{{-- /wrap --}}

</form>

<script>
(function(){
  // ========== Group definitions (synced from controller) ==========
  const GROUPS = @json(collect($groups)->map(fn($g) => ['label' => $g['label'], 'cols' => array_keys($g['cols'])]));

  const groupItems  = document.querySelectorAll('.group-item');
  const btnToggle   = document.getElementById('btnToggleAll');
  const colBadge    = document.getElementById('colBadge');
  const statColNum  = document.getElementById('statColNum');
  const selectedInfo= document.getElementById('selectedInfo');
  const previewTable = document.getElementById('previewTable');
  const previewEmpty = document.getElementById('previewEmptyState');
  const previewHead  = document.getElementById('previewHead');
  const previewBody  = document.getElementById('previewBody');
  const btnDownload = document.getElementById('btnDownload');

  // ---------- Helpers ----------
  function getChecked() {
    return [...groupItems].filter(el => el.classList.contains('checked')).map(el => el.dataset.group);
  }

  function totalCols(checked) {
    return checked.reduce((s, g) => s + (GROUPS[g]?.cols.length || 0), 0);
  }

  function updateStats() {
    const checked = getChecked();
    const n = totalCols(checked);
    colBadge.textContent  = '+' + n + ' kolom';
    statColNum.textContent = 1 + n; // +1 for No
    selectedInfo.textContent = checked.length + ' dari ' + Object.keys(GROUPS).length + ' grup';
    btnDownload.disabled = checked.length === 0;
    btnToggle.textContent = checked.length === Object.keys(GROUPS).length ? 'Batal Semua' : 'Pilih Semua';
    updatePreviewTable(checked);
  }

  function updatePreviewTable(checked) {
    if (!previewTable || !previewHead || !previewBody) return;

    if (checked.length === 0) {
      previewTable.style.display = 'none';
      if (previewEmpty) previewEmpty.style.display = 'block';
      return;
    }

    previewTable.style.display = 'table';
    if (previewEmpty) previewEmpty.style.display = 'none';

    // Build headers
    let headHtml = '<tr><th>No</th>';
    for (const gid of checked) {
      const g = GROUPS[gid];
      if (!g) continue;
      headHtml += '<th colspan="' + g.cols.length + '" class="group-sep-th" style="background:rgba(249,115,22,0.08); color:#f97316;">' + g.label + '</th>';
    }
    headHtml += '</tr><tr><th></th>';
    for (const gid of checked) {
      const g = GROUPS[gid];
      if (!g) continue;
      for (const col of g.cols) {
        headHtml += '<th>' + col + '</th>';
      }
    }
    headHtml += '</tr>';
    previewHead.innerHTML = headHtml;

    // Build body from data-cells attributes
    const rows = document.querySelectorAll('.preview-data-row');
    rows.forEach(row => {
      const cells = JSON.parse(row.dataset.cells || '{}');
      let html = '<td>' + row.dataset.row + '</td>';
      for (const gid of checked) {
        const groupCells = cells[gid] || [];
        for (const cell of groupCells) {
          const short = cell.length > 28 ? cell.substring(0, 28) + '…' : cell;
          html += '<td title="' + escHtml(cell) + '">' + escHtml(short) + '</td>';
        }
      }
      row.innerHTML = html;
    });
  }

  function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  // ---------- Events ----------
  groupItems.forEach(item => {
    const cb = item.querySelector('input[type=checkbox]');
    cb.addEventListener('change', () => {
      item.classList.toggle('checked', cb.checked);
      updateStats();
    });
  });

  btnToggle.addEventListener('click', () => {
    const allChecked = getChecked().length === Object.keys(GROUPS).length;
    groupItems.forEach(item => {
      const cb = item.querySelector('input[type=checkbox]');
      cb.checked = !allChecked;
      item.classList.toggle('checked', !allChecked);
    });
    updateStats();
  });

  // Apply filter reloads the page with filter params + selected groups
  document.getElementById('btnApplyFilter').addEventListener('click', () => {
    const form   = document.getElementById('dlForm');
    const params = new URLSearchParams();
    const gel    = document.getElementById('selGelombang').value;
    const stat   = document.getElementById('selStatus').value;
    if (gel)  params.set('gelombang', gel);
    if (stat) params.set('status', stat);
    getChecked().forEach(g => params.append('groups[]', g));
    window.location.href = '{{ route("admin.download.pendaftaran") }}?' + params.toString();
  });

  // On submit (download), do nothing special — form submits normally
  // but check at least 1 group selected
  document.getElementById('dlForm').addEventListener('submit', function(e) {
    if (getChecked().length === 0) {
      e.preventDefault();
      alert('Pilih minimal satu grup kolom untuk diunduh.');
    }
  });

  // Init
  updateStats();
})();
</script>
@endsection

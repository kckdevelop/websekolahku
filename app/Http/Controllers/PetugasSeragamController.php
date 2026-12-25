<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\PemesananSeragam;
use App\Models\PemesananSeragamItem;
use App\Models\SeragamItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasSeragamController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::query()
            ->whereNotNull('verified_at')
            ->withCount('pemesananSeragams')
            ->withSum('pemesananSeragams', 'total_harga')
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_daftar', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        if ($request->filter === 'belum') {
            $query->doesntHave('pemesananSeragams');
        } elseif ($request->filter === 'sudah') {
            $query->has('pemesananSeragams');
        }

        $perPage = (int) $request->input('per_page', 20);
        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 20;
        }

        $pendaftarans = $query->paginate($perPage)->withQueryString();

        $totalAll       = Pendaftaran::whereNotNull('verified_at')->count();
        $totalBelum     = Pendaftaran::whereNotNull('verified_at')->doesntHave('pemesananSeragams')->count();
        $totalSudah     = Pendaftaran::whereNotNull('verified_at')->has('pemesananSeragams')->count();
        $totalTransaksi = PemesananSeragam::count();
        $totalNominal   = (int) PemesananSeragam::sum('total_harga');

        if ($request->ajax()) {
            return view('petugas.seragam.table', compact('pendaftarans'))->render();
        }

        return view('petugas.seragam.index', compact(
            'pendaftarans',
            'totalAll',
            'totalBelum',
            'totalSudah',
            'totalTransaksi',
            'totalNominal'
        ));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        $pesanans = $pendaftaran->pemesananSeragams()->with('items')->get();
        $items = SeragamItem::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();

        return view('petugas.seragam.show', compact('pendaftaran', 'pesanans', 'items'));
    }

    public function createManual()
    {
        $items = SeragamItem::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();
        $pendaftaran = null;
        $pesanans = collect();

        return view('petugas.seragam.show', compact('pendaftaran', 'pesanans', 'items'));
    }

    public function cariPendaftar(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $results = Pendaftaran::query()
            ->where(function ($query) use ($q) {
                $query->where('no_daftar', 'like', "%{$q}%")
                      ->orWhere('nama_lengkap', 'like', "%{$q}%");
            })
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->map(function ($p) {
                return [
                    'id'           => $p->id,
                    'no_daftar'    => $p->no_daftar,
                    'nama_lengkap' => $p->nama_lengkap,
                    'jurusan'      => $p->diterima_di_jurusan ?? $p->pilihan_jurusan_1 ?? '',
                    'no_hp'          => $p->no_hp ?? $p->no_hp_ortu ?? '',
                    'asal_sekolah'   => $p->asal_sekolah ?? '',
                    'ukuran_seragam' => $p->ukuran_seragam ?? '',
                ];
            });

        return response()->json($results);
    }

    public function store(Request $request, ?Pendaftaran $pendaftaran = null)
    {
        $rules = [
            'tanggal_pesan'           => 'required|date',
            'catatan'                 => 'nullable|string|max:500',
            'items'                   => 'required|array|min:1',
            'items.*.seragam_item_id' => 'required|exists:seragam_items,id',
            'items.*.varian'          => 'nullable|in:standar,jumbo',
            'items.*.ukuran'          => 'nullable|string|max:30',
            'items.*.qty'             => 'required|integer|min:1|max:100',
        ];

        if (!$pendaftaran && $request->filled('pendaftaran_id')) {
            $pendaftaran = Pendaftaran::find($request->input('pendaftaran_id'));
        }

        if (!$pendaftaran) {
            $rules['nama_pemesan'] = 'required|string|max:150';
            $rules['no_daftar']    = 'nullable|string|max:50';
            $rules['jurusan']      = 'nullable|string|max:100';
            $rules['no_hp']        = 'nullable|string|max:30';
        }

        $validated = $request->validate($rules, [
            'items.required' => 'Pilih minimal 1 item seragam untuk dipesan.',
            'items.min'      => 'Pilih minimal 1 item seragam untuk dipesan.',
        ]);

        $pesanan = DB::transaction(function () use ($validated, $pendaftaran) {
            $totalHarga = 0;
            $detailRows = [];

            $itemModels = SeragamItem::whereIn(
                'id',
                collect($validated['items'])->pluck('seragam_item_id')->unique()
            )->get()->keyBy('id');

            foreach ($validated['items'] as $row) {
                $itemModel = $itemModels->get($row['seragam_item_id']);
                if (!$itemModel) {
                    continue;
                }

                $varian = null;
                $hargaSatuan = $itemModel->harga_standar;

                if ($itemModel->punya_varian_jumbo) {
                    $varian = ($row['varian'] ?? 'standar') === 'jumbo' ? 'jumbo' : 'standar';
                    $hargaSatuan = $varian === 'jumbo' ? $itemModel->harga_jumbo : $itemModel->harga_standar;
                }

                $ukuran = $itemModel->punya_ukuran ? ($row['ukuran'] ?? null) : null;
                $qty = (int) $row['qty'];
                $subtotal = $hargaSatuan * $qty;
                $totalHarga += $subtotal;

                $detailRows[] = [
                    'seragam_item_id' => $itemModel->id,
                    'nama_item'       => $itemModel->nama,
                    'varian'          => $varian,
                    'ukuran'          => $ukuran,
                    'harga_satuan'    => $hargaSatuan,
                    'qty'             => $qty,
                    'subtotal'        => $subtotal,
                ];
            }

            $pesanan = PemesananSeragam::create([
                'kode_pemesanan' => PemesananSeragam::generateKode(),
                'pendaftaran_id' => $pendaftaran?->id,
                'no_daftar'      => $pendaftaran ? $pendaftaran->no_daftar : ($validated['no_daftar'] ?? null),
                'nama_pemesan'   => $pendaftaran ? $pendaftaran->nama_lengkap : $validated['nama_pemesan'],
                'jurusan'        => $pendaftaran ? ($pendaftaran->diterima_di_jurusan ?? $pendaftaran->pilihan_jurusan_1) : ($validated['jurusan'] ?? null),
                'no_hp'          => $pendaftaran ? ($pendaftaran->no_hp ?? $pendaftaran->no_hp_ortu) : ($validated['no_hp'] ?? null),
                'tanggal_pesan'  => $validated['tanggal_pesan'],
                'total_harga'    => $totalHarga,
                'status'         => 'dipesan',
                'catatan'        => $validated['catatan'] ?? null,
                'petugas'        => auth()->user()->name,
            ]);

            $pesanan->items()->createMany($detailRows);

            return $pesanan;
        });

        return redirect()->route('petugas.seragam.bukti', $pesanan->id)
            ->with('success', 'Pemesanan seragam ' . $pesanan->kode_pemesanan . ' berhasil dicatat!');
    }

    public function edit(PemesananSeragam $pesanan)
    {
        $pesanan->load('items', 'pendaftaran');
        $items = SeragamItem::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();

        return view('petugas.seragam.edit', compact('pesanan', 'items'));
    }

    public function update(Request $request, PemesananSeragam $pesanan)
    {
        $rules = [
            'tanggal_pesan'           => 'required|date',
            'status'                  => 'required|in:dipesan,diproses,selesai',
            'catatan'                 => 'nullable|string|max:500',
            'items'                   => 'required|array|min:1',
            'items.*.seragam_item_id' => 'required|exists:seragam_items,id',
            'items.*.varian'          => 'nullable|in:standar,jumbo',
            'items.*.ukuran'          => 'nullable|string|max:30',
            'items.*.qty'             => 'required|integer|min:1|max:100',
        ];

        if (!$pesanan->pendaftaran_id) {
            $rules['nama_pemesan'] = 'required|string|max:150';
            $rules['no_daftar']    = 'nullable|string|max:50';
            $rules['jurusan']      = 'nullable|string|max:100';
            $rules['no_hp']        = 'nullable|string|max:30';
        }

        $validated = $request->validate($rules, [
            'items.required' => 'Pilih minimal 1 item seragam.',
            'items.min'      => 'Pilih minimal 1 item seragam.',
        ]);

        DB::transaction(function () use ($validated, $pesanan) {
            $totalHarga = 0;
            $detailRows = [];

            $itemModels = SeragamItem::whereIn(
                'id',
                collect($validated['items'])->pluck('seragam_item_id')->unique()
            )->get()->keyBy('id');

            foreach ($validated['items'] as $row) {
                $itemModel = $itemModels->get($row['seragam_item_id']);
                if (!$itemModel) {
                    continue;
                }

                $varian = null;
                $hargaSatuan = $itemModel->harga_standar;

                if ($itemModel->punya_varian_jumbo) {
                    $varian = ($row['varian'] ?? 'standar') === 'jumbo' ? 'jumbo' : 'standar';
                    $hargaSatuan = $varian === 'jumbo' ? $itemModel->harga_jumbo : $itemModel->harga_standar;
                }

                $ukuran = $itemModel->punya_ukuran ? ($row['ukuran'] ?? null) : null;
                $qty = (int) $row['qty'];
                $subtotal = $hargaSatuan * $qty;
                $totalHarga += $subtotal;

                $detailRows[] = [
                    'seragam_item_id' => $itemModel->id,
                    'nama_item'       => $itemModel->nama,
                    'varian'          => $varian,
                    'ukuran'          => $ukuran,
                    'harga_satuan'    => $hargaSatuan,
                    'qty'             => $qty,
                    'subtotal'        => $subtotal,
                ];
            }

            $updateData = [
                'tanggal_pesan' => $validated['tanggal_pesan'],
                'status'        => $validated['status'],
                'catatan'       => $validated['catatan'] ?? null,
                'total_harga'   => $totalHarga,
            ];

            if (!$pesanan->pendaftaran_id) {
                $updateData['nama_pemesan'] = $validated['nama_pemesan'];
                $updateData['no_daftar']    = $validated['no_daftar'] ?? null;
                $updateData['jurusan']      = $validated['jurusan'] ?? null;
                $updateData['no_hp']        = $validated['no_hp'] ?? null;
            }

            $pesanan->update($updateData);
            $pesanan->items()->delete();
            $pesanan->items()->createMany($detailRows);
        });

        return redirect()->route('petugas.seragam.laporan')
            ->with('success', 'Pemesanan ' . $pesanan->kode_pemesanan . ' berhasil diperbarui.');
    }

    public function updateStatus(Request $request, PemesananSeragam $pesanan)
    {
        $request->validate([
            'status' => 'required|in:dipesan,diproses,selesai',
        ]);

        $pesanan->update(['status' => $request->status]);

        return back()->with('success', 'Status pemesanan ' . $pesanan->kode_pemesanan . ' berhasil diperbarui.');
    }

    public function destroy(PemesananSeragam $pesanan)
    {
        $kode = $pesanan->kode_pemesanan;
        $pesanan->delete();

        return back()->with('success', "Pemesanan {$kode} berhasil dihapus.");
    }

    public function bukti(PemesananSeragam $pesanan)
    {
        $pesanan->load('items', 'pendaftaran');
        return view('petugas.seragam.bukti', compact('pesanan'));
    }

    public function laporan(Request $request)
    {
        $query = PemesananSeragam::with('items')->orderByDesc('tanggal_pesan')->orderByDesc('id');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pesan', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pesan', '<=', $request->tanggal_selesai);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pemesanan', 'like', "%{$search}%")
                  ->orWhere('nama_pemesan', 'like', "%{$search}%")
                  ->orWhere('no_daftar', 'like', "%{$search}%");
            });
        }

        $pesanans = $query->get();

        $totalTransaksi = $pesanans->count();
        $totalNominal   = $pesanans->sum('total_harga');
        $totalItemQty   = $pesanans->sum(fn ($p) => $p->items->sum('qty'));

        // Rekapitulasi kebutuhan per item, varian, dan ukuran
        $rekapItems = PemesananSeragamItem::query()
            ->whereIn('pemesanan_seragam_id', $pesanans->pluck('id'))
            ->select(
                'nama_item',
                'varian',
                'ukuran',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(subtotal) as total_subtotal')
            )
            ->groupBy('nama_item', 'varian', 'ukuran')
            ->orderBy('nama_item')
            ->orderBy('varian')
            ->orderBy('ukuran')
            ->get();

        return view('petugas.seragam.laporan', compact(
            'pesanans',
            'totalTransaksi',
            'totalNominal',
            'totalItemQty',
            'rekapItems'
        ));
    }

    // ── PENGATURAN POINT ITEM & UKURAN ────────────────────────────────────────

    public function items()
    {
        $items = SeragamItem::orderBy('urutan')->orderBy('id')->get();
        return view('petugas.seragam.items', compact('items'));
    }

    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:150',
            'kategori'       => 'required|string|max:80',
            'harga_standar'  => 'required|integer|min:0',
            'harga_jumbo'    => 'nullable|integer|min:0',
            'punya_ukuran'   => 'nullable|boolean',
            'pilihan_ukuran' => 'nullable|string|max:150',
            'urutan'         => 'nullable|integer|min:0',
            'wajib'          => 'nullable|boolean',
        ]);

        $punyaUkuran = $request->boolean('punya_ukuran');

        SeragamItem::create([
            'nama'           => $validated['nama'],
            'kategori'       => $validated['kategori'],
            'harga_standar'  => $validated['harga_standar'],
            'harga_jumbo'    => $request->filled('harga_jumbo') ? $validated['harga_jumbo'] : null,
            'punya_ukuran'   => $punyaUkuran,
            'pilihan_ukuran' => $punyaUkuran ? ($validated['pilihan_ukuran'] ?: SeragamItem::DEFAULT_UKURAN) : null,
            'urutan'         => $validated['urutan'] ?? (SeragamItem::max('urutan') + 1),
            'aktif'          => true,
            'wajib'          => $request->boolean('wajib'),
        ]);

        return redirect()->route('petugas.seragam.items')
            ->with('success', 'Item seragam "' . $validated['nama'] . '" berhasil ditambahkan.');
    }

    public function updateItem(Request $request, SeragamItem $item)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:150',
            'kategori'       => 'required|string|max:80',
            'harga_standar'  => 'required|integer|min:0',
            'harga_jumbo'    => 'nullable|integer|min:0',
            'punya_ukuran'   => 'nullable|boolean',
            'pilihan_ukuran' => 'nullable|string|max:150',
            'urutan'         => 'nullable|integer|min:0',
            'wajib'          => 'nullable|boolean',
        ]);

        $punyaUkuran = $request->boolean('punya_ukuran');

        $item->update([
            'nama'           => $validated['nama'],
            'kategori'       => $validated['kategori'],
            'harga_standar'  => $validated['harga_standar'],
            'harga_jumbo'    => $request->filled('harga_jumbo') ? $validated['harga_jumbo'] : null,
            'punya_ukuran'   => $punyaUkuran,
            'pilihan_ukuran' => $punyaUkuran ? ($validated['pilihan_ukuran'] ?: SeragamItem::DEFAULT_UKURAN) : null,
            'urutan'         => $validated['urutan'] ?? $item->urutan,
            'wajib'          => $request->boolean('wajib'),
        ]);

        return redirect()->route('petugas.seragam.items')
            ->with('success', 'Item seragam "' . $item->nama . '" berhasil diperbarui.');
    }

    public function toggleItem(SeragamItem $item)
    {
        $item->update(['aktif' => !$item->aktif]);

        return redirect()->route('petugas.seragam.items')
            ->with('success', 'Status item "' . $item->nama . '" berhasil diubah.');
    }

    public function destroyItem(SeragamItem $item)
    {
        $nama = $item->nama;
        $item->delete();

        return redirect()->route('petugas.seragam.items')
            ->with('success', 'Item seragam "' . $nama . '" berhasil dihapus.');
    }
}


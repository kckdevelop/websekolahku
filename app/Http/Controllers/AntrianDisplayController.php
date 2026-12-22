<?php

namespace App\Http\Controllers;

use App\Models\AntrianPanggilan;
use App\Models\AntrianRunningText;
use App\Models\AntrianUnit;
use App\Models\AntrianVideoSetting;
use Illuminate\Http\Request;

class AntrianDisplayController extends Controller
{
    /**
     * Halaman kiosk ambil nomor antrian.
     */
    public function ambilIndex()
    {
        $units = AntrianUnit::where('status', 'aktif')->orderBy('id')->get();
        return view('antrian.ambil', compact('units'));
    }

    /**
     * Proses generate nomor antrian baru.
     */
    public function ambilStore(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:antrian_units,id',
        ]);

        $unit = AntrianUnit::where('status', 'aktif')->findOrFail($request->unit_id);

        $last = AntrianPanggilan::where('unit_id', $unit->id)
            ->whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        if ($last && str_contains($last->nomor_antrian, '-')) {
            $parts = explode('-', $last->nomor_antrian);
            $nextNumber = ((int) end($parts)) + 1;
        } else {
            $nextNumber = 1;
        }

        $nomor = $unit->kode_unit . '-' . $nextNumber;

        $antrian = AntrianPanggilan::create([
            'unit_id'       => $unit->id,
            'nomor_antrian' => $nomor,
            'status'        => 'waiting',
            'is_announced'  => false,
        ]);

        return redirect()->route('antrian.selesai', $antrian->id);
    }

    /**
     * Halaman konfirmasi nomor antrian yang baru diambil.
     */
    public function selesai($id)
    {
        $antrian = AntrianPanggilan::with('unit')->findOrFail($id);
        return view('antrian.selesai', compact('antrian'));
    }

    /**
     * Halaman cetak struk nomor antrian.
     */
    public function cetak($id)
    {
        $antrian = AntrianPanggilan::with('unit')->findOrFail($id);
        return view('antrian.cetak', compact('antrian'));
    }

    /**
     * Layar TV Display antrian.
     */
    public function display()
    {
        $videos = AntrianVideoSetting::where('is_active', true)->orderBy('id')->get();
        $runningText = AntrianRunningText::where('is_active', true)->first();

        $antrianPerUnit = AntrianPanggilan::with(['unit', 'loket'])
            ->whereIn('status', ['called', 'done'])
            ->whereDate('created_at', today())
            ->orderBy('dipanggil_at', 'desc')
            ->get()
            ->groupBy('unit_id');

        return view('antrian.display', compact('videos', 'runningText', 'antrianPerUnit'));
    }

    /**
     * Partial AJAX daftar antrian terkini per unit.
     */
    public function displayList()
    {
        $antrianPerUnit = AntrianPanggilan::with(['unit', 'loket'])
            ->whereIn('status', ['called', 'done'])
            ->whereDate('created_at', today())
            ->orderBy('dipanggil_at', 'desc')
            ->get()
            ->groupBy('unit_id');

        return view('antrian.partials.list-display', compact('antrianPerUnit'));
    }

    /**
     * Endpoint JSON untuk mengambil panggilan terbaru yang belum disuarakan display.
     */
    public function nextPanggilan()
    {
        $panggilan = AntrianPanggilan::with(['unit', 'loket'])
            ->where('status', 'called')
            ->where('is_announced', false)
            ->whereNotNull('loket_id')
            ->whereDate('created_at', today())
            ->orderBy('dipanggil_at', 'asc')
            ->first();

        if (!$panggilan) {
            return response()->json(null);
        }

        $panggilan->update(['is_announced' => true]);

        return response()->json([
            'id'            => $panggilan->id,
            'nomor_antrian' => $panggilan->nomor_antrian,
            'dipanggil_at'  => $panggilan->dipanggil_at?->toIso8601String(),
            'unit'          => [
                'unit' => $panggilan->unit?->unit ?? 'Unit Layanan',
            ],
            'loket'         => [
                'nama_loket' => $panggilan->loket?->nama_loket ?? 'Loket',
            ],
        ]);
    }
}


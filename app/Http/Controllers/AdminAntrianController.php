<?php

namespace App\Http\Controllers;

use App\Models\AntrianLogPanggilan;
use App\Models\AntrianLoket;
use App\Models\AntrianPanggilan;
use App\Models\AntrianRunningText;
use App\Models\AntrianUnit;
use App\Models\AntrianVideoSetting;
use App\Models\GaleriVideo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminAntrianController extends Controller
{
    /**
     * Halaman pengelolaan antrian terpadu di Admin Utama.
     */
    public function index()
    {
        $units = AntrianUnit::withCount([
            'lokets',
            'panggilans as waiting_count' => fn ($q) => $q->where('status', 'waiting')->whereDate('created_at', today()),
            'panggilans as total_today_count' => fn ($q) => $q->whereDate('created_at', today()),
            'panggilans as total_all_count',
        ])->orderBy('id')->get();

        $lokets = AntrianLoket::with(['unit', 'user'])->orderBy('unit_id')->orderBy('id')->get();
        $petugasUsers = User::whereIn('role', ['petugas', 'admin_pendaftaran', 'admin', 'super_admin'])
            ->orderByRaw("CASE WHEN role = 'petugas' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        $runningText = AntrianRunningText::first() ?? new AntrianRunningText(['text' => '', 'is_active' => false]);
        $videos = AntrianVideoSetting::orderBy('id')->get();
        $galeriVideos = GaleriVideo::orderBy('tanggal', 'desc')->get();

        $stats = [
            'waiting' => AntrianPanggilan::where('status', 'waiting')->whereDate('created_at', today())->count(),
            'called'  => AntrianPanggilan::where('status', 'called')->whereDate('created_at', today())->count(),
            'done'    => AntrianPanggilan::where('status', 'done')->whereDate('created_at', today())->count(),
            'skipped' => AntrianPanggilan::where('status', 'skipped')->whereDate('created_at', today())->count(),
        ];

        return view('admin.antrian.index', compact(
            'units',
            'lokets',
            'petugasUsers',
            'runningText',
            'videos',
            'galeriVideos',
            'stats'
        ));
    }

    public function storeUnit(Request $request)
    {
        $request->validate([
            'unit'      => 'required|string|max:100',
            'kode_unit' => 'required|string|max:10|unique:antrian_units,kode_unit',
            'status'    => ['nullable', Rule::in(['aktif', 'non-aktif'])],
        ]);

        AntrianUnit::create([
            'unit'      => $request->unit,
            'kode_unit' => strtoupper(trim($request->kode_unit)),
            'status'    => $request->input('status', 'aktif'),
        ]);

        return redirect()->route('admin.antrian.index', ['tab' => 'unit'])
            ->with('success', 'Unit layanan berhasil ditambahkan.');
    }

    public function updateUnit(Request $request, $id)
    {
        $unit = AntrianUnit::findOrFail($id);

        $request->validate([
            'unit'      => 'required|string|max:100',
            'kode_unit' => 'required|string|max:10|unique:antrian_units,kode_unit,' . $unit->id,
            'status'    => ['required', Rule::in(['aktif', 'non-aktif'])],
        ]);

        $unit->update([
            'unit'      => $request->unit,
            'kode_unit' => strtoupper(trim($request->kode_unit)),
            'status'    => $request->status,
        ]);

        return redirect()->route('admin.antrian.index', ['tab' => 'unit'])
            ->with('success', 'Unit layanan berhasil diperbarui.');
    }

    public function destroyUnit($id)
    {
        $unit = AntrianUnit::findOrFail($id);
        $unit->delete();

        return redirect()->route('admin.antrian.index', ['tab' => 'unit'])
            ->with('success', 'Unit layanan berhasil dihapus.');
    }

    public function storeLoket(Request $request)
    {
        $request->validate([
            'unit_id'    => 'required|exists:antrian_units,id',
            'nama_loket' => 'required|string|max:100',
            'user_id'    => 'nullable|exists:users,id',
            'status'     => ['required', Rule::in(['aktif', 'non-aktif'])],
        ]);

        AntrianLoket::create([
            'unit_id'    => $request->unit_id,
            'nama_loket' => $request->nama_loket,
            'user_id'    => $request->input('user_id') ?: null,
            'status'     => $request->status,
        ]);

        return redirect()->route('admin.antrian.index', ['tab' => 'loket'])
            ->with('success', 'Loket berhasil ditambahkan.');
    }

    public function updateLoket(Request $request, $id)
    {
        $loket = AntrianLoket::findOrFail($id);

        $request->validate([
            'unit_id'    => 'required|exists:antrian_units,id',
            'nama_loket' => 'required|string|max:100',
            'user_id'    => 'nullable|exists:users,id',
            'status'     => ['required', Rule::in(['aktif', 'non-aktif'])],
        ]);

        $loket->update([
            'unit_id'    => $request->unit_id,
            'nama_loket' => $request->nama_loket,
            'user_id'    => $request->input('user_id') ?: null,
            'status'     => $request->status,
        ]);

        return redirect()->route('admin.antrian.index', ['tab' => 'loket'])
            ->with('success', 'Loket berhasil diperbarui.');
    }

    public function updateKetugasanLoket(Request $request)
    {
        $request->validate([
            'assignments'   => 'nullable|array',
            'assignments.*' => 'nullable|exists:users,id',
        ]);

        $assignments = $request->input('assignments', []);

        foreach ($assignments as $loketId => $userId) {
            AntrianLoket::where('id', (int) $loketId)->update([
                'user_id' => $userId ? (int) $userId : null,
            ]);
        }

        return redirect()->route('admin.antrian.index', ['tab' => 'ketugasan'])
            ->with('success', 'Pengaturan ketugasan loket berhasil disimpan.');
    }

    public function destroyLoket($id)
    {
        $loket = AntrianLoket::findOrFail($id);
        $loket->delete();

        return redirect()->route('admin.antrian.index', ['tab' => 'loket'])
            ->with('success', 'Loket berhasil dihapus.');
    }

    public function resetUnit($unitId)
    {
        $unit = AntrianUnit::findOrFail($unitId);
        $deleted = AntrianPanggilan::where('unit_id', $unitId)->delete();

        return redirect()->route('admin.antrian.index', ['tab' => 'reset'])
            ->with('success', "Antrian pada unit {$unit->unit} berhasil direset ({$deleted} data dihapus).");
    }

    public function updateRunningText(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:500',
        ]);

        $runningText = AntrianRunningText::first();
        $data = [
            'text'      => $request->text,
            'is_active' => $request->boolean('is_active'),
        ];

        if (!$runningText) {
            AntrianRunningText::create($data);
        } else {
            $runningText->update($data);
        }

        return redirect()->route('admin.antrian.index', ['tab' => 'display'])
            ->with('success', 'Running text display berhasil diperbarui.');
    }

    public function storeVideo(Request $request)
    {
        $request->validate([
            'title'           => 'nullable|string|max:255',
            'video_file'      => 'nullable|file|mimes:mp4,mov,avi,wmv,webm|max:122400',
            'embed_url'       => 'nullable|url|max:500',
            'galeri_video_id' => 'nullable|exists:galeri_videos,id',
        ]);

        $fileName = null;
        $embedUrl = $this->normalizeEmbedUrl($request->embed_url);
        $title = $request->title;

        if ($request->filled('galeri_video_id')) {
            $galeri = GaleriVideo::findOrFail($request->galeri_video_id);
            $embedUrl = 'https://www.youtube.com/embed/' . $galeri->youtube_id;
            if (!$title) {
                $title = $galeri->judul;
            }
        }

        if ($request->hasFile('video_file')) {
            $fileName = $request->file('video_file')->store('antrian-videos', 'public');
        }

        if (!$fileName && !$embedUrl) {
            return redirect()->route('admin.antrian.index', ['tab' => 'display'])
                ->with('error', 'Harap isi Link YouTube/Embed, pilih dari Galeri Video, atau upload file video.');
        }

        AntrianVideoSetting::create([
            'title'      => $title ?: 'Video Display',
            'video_path' => $fileName,
            'embed_url'  => $embedUrl,
            'is_active'  => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.antrian.index', ['tab' => 'display'])
            ->with('success', 'Video berhasil ditambahkan ke playlist display.');
    }

    public function toggleVideo($id)
    {
        $video = AntrianVideoSetting::findOrFail($id);
        $video->update(['is_active' => !$video->is_active]);

        return redirect()->route('admin.antrian.index', ['tab' => 'display'])
            ->with('success', 'Status video berhasil diperbarui.');
    }

    public function destroyVideo($id)
    {
        $video = AntrianVideoSetting::findOrFail($id);
        if ($video->video_path && Storage::disk('public')->exists($video->video_path)) {
            Storage::disk('public')->delete($video->video_path);
        }
        $video->delete();

        return redirect()->route('admin.antrian.index', ['tab' => 'display'])
            ->with('success', 'Video berhasil dihapus dari playlist display.');
    }

    public function laporan(Request $request)
    {
        $tanggalAwal = $request->input('tanggal_awal', now()->toDateString());
        $tanggalAkhir = $request->input('tanggal_akhir', now()->toDateString());

        $query = AntrianLogPanggilan::with(['unit', 'loket'])
            ->whereDate('created_at', '>=', $tanggalAwal)
            ->whereDate('created_at', '<=', $tanggalAkhir);

        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
        }
        if ($request->filled('loket_id')) {
            $query->where('loket_id', $request->loket_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $units = AntrianUnit::orderBy('unit')->get();
        $lokets = AntrianLoket::orderBy('nama_loket')->get();

        return view('admin.antrian.laporan', compact(
            'logs',
            'units',
            'lokets',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }

    public function exportLaporan(Request $request)
    {
        $tanggalAwal = $request->input('tanggal_awal', now()->toDateString());
        $tanggalAkhir = $request->input('tanggal_akhir', now()->toDateString());

        $query = AntrianLogPanggilan::with(['unit', 'loket'])
            ->whereDate('created_at', '>=', $tanggalAwal)
            ->whereDate('created_at', '<=', $tanggalAkhir);

        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
        }
        if ($request->filled('loket_id')) {
            $query->where('loket_id', $request->loket_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        $filename = 'laporan-antrian-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['Nomor Antrian', 'Unit', 'Loket', 'Status', 'Dipanggil Pada', 'Diproses Pada', 'Tanggal']);

            foreach ($data as $item) {
                fputcsv($file, [
                    $item->nomor_antrian,
                    $item->unit?->unit ?? '-',
                    $item->loket?->nama_loket ?? '-',
                    strtoupper($item->status),
                    $item->dipanggil_at?->format('H:i:s') ?? '-',
                    $item->diproses_at?->format('H:i:s') ?? '-',
                    $item->created_at?->format('Y-m-d H:i:s') ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function normalizeEmbedUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/|youtube\.com/shorts/)([A-Za-z0-9_-]{6,})~', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return $url;
    }
}


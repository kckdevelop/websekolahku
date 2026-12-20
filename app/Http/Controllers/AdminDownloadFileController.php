<?php

namespace App\Http\Controllers;

use App\Models\DownloadFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDownloadFileController extends Controller
{
    public function index(Request $request)
    {
        $query = DownloadFile::orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('file_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $files = $query->get();
        $kategoriList = DownloadFile::whereNotNull('kategori')->where('kategori', '!=', '')->distinct()->orderBy('kategori')->pluck('kategori');
        $totalFiles = DownloadFile::count();
        $totalAktif = DownloadFile::where('aktif', true)->count();
        $totalDownloads = (int) DownloadFile::sum('jumlah_download');

        return view('admin.download_file.index', compact(
            'files',
            'kategoriList',
            'totalFiles',
            'totalAktif',
            'totalDownloads'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'file'      => 'required|file|max:20480|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png',
        ], [
            'judul.required' => 'Judul file wajib diisi.',
            'file.required'  => 'File wajib diunggah.',
            'file.max'       => 'Ukuran file maksimal 20 MB.',
            'file.mimes'     => 'Format file harus PDF, Word, Excel, PowerPoint, ZIP/RAR, atau gambar (JPG/PNG).',
        ]);

        $uploaded = $request->file('file');
        $path = $uploaded->store('downloads', 'public');

        DownloadFile::create([
            'judul'     => $validated['judul'],
            'kategori'  => $validated['kategori'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_path' => $path,
            'file_name' => $uploaded->getClientOriginalName(),
            'file_size' => $uploaded->getSize(),
            'file_ext'  => strtolower($uploaded->getClientOriginalExtension()),
            'aktif'     => $request->has('aktif'),
        ]);

        return redirect()->route('admin.download-file.index')
            ->with('success', 'File berhasil diunggah dan ditambahkan ke daftar download.');
    }

    public function update(Request $request, DownloadFile $downloadFile)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'file'      => 'nullable|file|max:20480|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png',
        ], [
            'judul.required' => 'Judul file wajib diisi.',
            'file.max'       => 'Ukuran file maksimal 20 MB.',
            'file.mimes'     => 'Format file harus PDF, Word, Excel, PowerPoint, ZIP/RAR, atau gambar (JPG/PNG).',
        ]);

        $data = [
            'judul'     => $validated['judul'],
            'kategori'  => $validated['kategori'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'aktif'     => $request->has('aktif'),
        ];

        if ($request->hasFile('file')) {
            if ($downloadFile->file_path && Storage::disk('public')->exists($downloadFile->file_path)) {
                Storage::disk('public')->delete($downloadFile->file_path);
            }
            $uploaded = $request->file('file');
            $data['file_path'] = $uploaded->store('downloads', 'public');
            $data['file_name'] = $uploaded->getClientOriginalName();
            $data['file_size'] = $uploaded->getSize();
            $data['file_ext']  = strtolower($uploaded->getClientOriginalExtension());
        }

        $downloadFile->update($data);

        return redirect()->route('admin.download-file.index')
            ->with('success', 'Data file download berhasil diperbarui.');
    }

    public function toggleAktif(DownloadFile $downloadFile)
    {
        $downloadFile->update([
            'aktif' => !$downloadFile->aktif,
        ]);

        $statusText = $downloadFile->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.download-file.index')
            ->with('success', "File \"{$downloadFile->judul}\" berhasil {$statusText}.");
    }

    public function destroy(DownloadFile $downloadFile)
    {
        if ($downloadFile->file_path && Storage::disk('public')->exists($downloadFile->file_path)) {
            Storage::disk('public')->delete($downloadFile->file_path);
        }

        $downloadFile->delete();

        return redirect()->route('admin.download-file.index')
            ->with('success', 'File download berhasil dihapus.');
    }
}


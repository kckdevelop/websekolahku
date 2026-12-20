<?php

namespace App\Http\Controllers;

use App\Models\SoalMatematika;
use Illuminate\Http\Request;

class AdminSoalMatematikaController extends Controller
{
    public function index(Request $request)
    {
        $query = SoalMatematika::orderBy('urutan')->orderBy('id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('aktif', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('aktif', false);
            }
        }

        $soalList = $query->get();
        $totalSoal = SoalMatematika::count();
        $totalAktif = SoalMatematika::where('aktif', true)->count();
        $totalNonaktif = $totalSoal - $totalAktif;
        $nextUrutan = (SoalMatematika::max('urutan') ?? 0) + 1;

        return view('admin.soal_matematika.index', compact(
            'soalList',
            'totalSoal',
            'totalAktif',
            'totalNonaktif',
            'nextUrutan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'urutan'     => 'required|integer|min:1',
            'pertanyaan' => 'required|string',
            'opsi_a'     => 'required|string|max:255',
            'opsi_b'     => 'required|string|max:255',
            'opsi_c'     => 'required|string|max:255',
            'opsi_d'     => 'required|string|max:255',
            'kunci'      => 'required|in:A,B,C,D',
        ], [
            'urutan.required'     => 'Nomor urut soal wajib diisi.',
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'opsi_a.required'     => 'Opsi A wajib diisi.',
            'opsi_b.required'     => 'Opsi B wajib diisi.',
            'opsi_c.required'     => 'Opsi C wajib diisi.',
            'opsi_d.required'     => 'Opsi D wajib diisi.',
            'kunci.required'      => 'Kunci jawaban wajib dipilih.',
        ]);

        $validated['kunci'] = strtoupper($validated['kunci']);
        $validated['aktif'] = $request->has('aktif');

        SoalMatematika::create($validated);

        return redirect()->route('admin.soal-matematika.index')
            ->with('success', 'Soal matematika dasar berhasil ditambahkan.');
    }

    public function update(Request $request, SoalMatematika $soalMatematika)
    {
        $validated = $request->validate([
            'urutan'     => 'required|integer|min:1',
            'pertanyaan' => 'required|string',
            'opsi_a'     => 'required|string|max:255',
            'opsi_b'     => 'required|string|max:255',
            'opsi_c'     => 'required|string|max:255',
            'opsi_d'     => 'required|string|max:255',
            'kunci'      => 'required|in:A,B,C,D',
        ], [
            'urutan.required'     => 'Nomor urut soal wajib diisi.',
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'opsi_a.required'     => 'Opsi A wajib diisi.',
            'opsi_b.required'     => 'Opsi B wajib diisi.',
            'opsi_c.required'     => 'Opsi C wajib diisi.',
            'opsi_d.required'     => 'Opsi D wajib diisi.',
            'kunci.required'      => 'Kunci jawaban wajib dipilih.',
        ]);

        $validated['kunci'] = strtoupper($validated['kunci']);
        $validated['aktif'] = $request->has('aktif');

        $soalMatematika->update($validated);

        return redirect()->route('admin.soal-matematika.index')
            ->with('success', 'Soal matematika dasar berhasil diperbarui.');
    }

    public function toggleAktif(SoalMatematika $soalMatematika)
    {
        $soalMatematika->update([
            'aktif' => !$soalMatematika->aktif,
        ]);

        $statusText = $soalMatematika->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.soal-matematika.index')
            ->with('success', "Soal nomor {$soalMatematika->urutan} berhasil {$statusText}.");
    }

    public function destroy(SoalMatematika $soalMatematika)
    {
        $soalMatematika->delete();

        return redirect()->route('admin.soal-matematika.index')
            ->with('success', 'Soal matematika dasar berhasil dihapus.');
    }
}


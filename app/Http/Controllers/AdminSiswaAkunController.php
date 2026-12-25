<?php

namespace App\Http\Controllers;

use App\Models\SiswaAkun;
use Illuminate\Http\Request;

class AdminSiswaAkunController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $verifikasi = $request->input('verifikasi', 'semua');
        $formStatus = $request->input('form', 'semua');
        $perPage = (int) $request->input('per_page', 25);

        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 25;
        }

        $query = SiswaAkun::with('pendaftaran')->orderBy('created_at', 'desc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('no_wa', 'like', "%{$search}%")
                    ->orWhereHas('pendaftaran', function ($sub) use ($search) {
                        $sub->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('no_daftar', 'like', "%{$search}%")
                            ->orWhere('asal_sekolah', 'like', "%{$search}%")
                            ->orWhere('no_hp_siswa', 'like', "%{$search}%");
                    });
            });
        }

        if ($verifikasi === 'sudah') {
            $query->where('is_verified', true);
        } elseif ($verifikasi === 'belum') {
            $query->where('is_verified', false);
        }

        if ($formStatus === 'sudah') {
            $query->whereHas('pendaftaran');
        } elseif ($formStatus === 'belum') {
            $query->whereDoesntHave('pendaftaran');
        }

        $akuns = $query->paginate($perPage)->withQueryString();

        $totalAkun = SiswaAkun::count();
        $totalVerified = SiswaAkun::where('is_verified', true)->count();
        $totalSudahForm = SiswaAkun::whereHas('pendaftaran')->count();
        $totalBelumForm = SiswaAkun::whereDoesntHave('pendaftaran')->count();

        return view('admin.akun_pendaftar.index', compact(
            'akuns',
            'search',
            'verifikasi',
            'formStatus',
            'totalAkun',
            'totalVerified',
            'totalSudahForm',
            'totalBelumForm'
        ));
    }

    public function show(SiswaAkun $siswaAkun)
    {
        $siswaAkun->load('pendaftaran');

        return view('admin.akun_pendaftar.show', compact('siswaAkun'));
    }

    public function destroy(SiswaAkun $siswaAkun)
    {
        $noWa = $siswaAkun->no_wa;
        $siswaAkun->delete();

        return redirect()
            ->route('admin.akun-pendaftar.index')
            ->with('success', "Akun pendaftar ({$noWa}) berhasil dihapus. Siswa kini dapat mendaftar ulang dengan nomor tersebut.");
    }
}


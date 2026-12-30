<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Krs;
use App\Models\Matakuliah;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    /* =========================
       Dashboard Mahasiswa
       ========================= */
    public function index()
    {
        return view('mahasiswa.dashboard');
    }

    /* =========================
       Ambil KRS
       ========================= */
    public function ambilKRS()
    {
        $matakuliah = Matakuliah::all();
        return view('mahasiswa.ambil', compact('matakuliah'));
    }

    /* =========================
       Simpan KRS
       ========================= */
    public function simpanKRS(Request $request)
    {
        $user = Auth::user();
        $tanggal = now();

        foreach ($request->kode_mk as $kode) {
            /* cari detail matkul berdasarkan kode */
            $mk = Matakuliah::where('kode_mk', $kode)->first();

            if ($mk) {
                KRS::create([
                    'username'          => $user->username,
                    'kode_mk'           => $kode,
                    'sks'               => $mk->sks,
                    'status'            => 'menunggu', // ganti dari 'pending'
                    'tanggal_pengajuan' => $tanggal,
                ]);
            }
        }

        return redirect()->route('mahasiswa.ambil_krs')->with('success', 'KRS berhasil disimpan.');
    }

    /* =========================
       Tampil KRS
       ========================= */
    public function tampilKRS()
    {
        $username = Auth::user()->username;

        $krs = Krs::with('matakuliah')
            ->where('username', $username)
            ->get();

        /* Hitung total SKS langsung dari relasi */
        $totalSks = $krs->sum(function ($item) {
            return $item->matakuliah->sks ?? 0;
        });

        return view('mahasiswa.tampil', compact('krs', 'totalSks'));
    }

    /* =========================
       Cetak KRS (PDF)
       ========================= */
    public function cetakKRS()
    {
        $user = Auth::user();

        $krs = Krs::with('matakuliah')
            ->where('username', $user->username)
            ->get();

        $totalSks = $krs->sum(fn($item) => $item->matakuliah->sks ?? 0);

        return view('mahasiswa.cetak', compact('user', 'krs', 'totalSks'));
    }

    /* =========================
       Profil Mahasiswa
       ========================= */
    public function showProfile()
    {
        $user = Auth::user();
        return view('mahasiswa.profil', compact('user'));
    }
}

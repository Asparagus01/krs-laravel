<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Krs;

class DosenController extends Controller
{
    // Tampilan dashboard
    public function dashboard()
    {
        $totalPengajuan = Krs::count();
        $totalDisetujui = Krs::where('status', 'disetujui')->count();
        $totalDitolak = Krs::where('status', 'ditolak')->count();

        return view('dosen.dashboard', compact('totalPengajuan', 'totalDisetujui', 'totalDitolak'));
    }

    // Tampilan daftar pengajuan
    public function index()
{
    $pengajuan = Krs::with(['mahasiswa', 'matakuliah'])
        ->orderBy('tanggal_pengajuan', 'desc')
        ->get();

    return view('dosen.pengajuan', compact('pengajuan'));
}


    public function setujui($id)
    {
        $krs = Krs::where('id_krs', $id)->firstOrFail();
        $krs->update(['status' => 'disetujui']);

        return back()->with('success', 'KRS disetujui.');
    }

    public function tolak($id)
    {
        $krs = Krs::where('id_krs', $id)->firstOrFail();
        $krs->update(['status' => 'ditolak']);

        return back()->with('error', 'KRS ditolak.');
    }
}

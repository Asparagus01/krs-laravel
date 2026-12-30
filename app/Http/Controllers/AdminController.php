<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Matakuliah;
use App\Models\Krs;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalDosen = User::where('role', 'dosen')->count();
        $totalMhs = User::where('role', 'mahasiswa')->count();
        $totalMatkul = Matakuliah::count();
        $totalKrs = Krs::count();

        $krsStatus = Krs::select('status')
                        ->get()
                        ->groupBy('status')
                        ->map(fn($item) => $item->count());

        $krsPerMatkul = Krs::select('kode_mk')
                        ->get()
                        ->groupBy('kode_mk')
                        ->map(fn($item) => $item->count());

        return view('admin.dashboard', compact(
            'totalDosen', 'totalMhs', 'totalMatkul', 'totalKrs', 'krsStatus', 'krsPerMatkul'
        ));
    }

    public function dataDosen()
    {
        $dosen = User::where('role', 'dosen')->get();
        return view('admin.data.dosen', compact('dosen'));
    }

    public function dataMahasiswa()
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        return view('admin.data.mahasiswa', compact('mahasiswa'));
    }

    public function dataMatkul()
    {
        $matkul = Matakuliah::all();
        return view('admin.data.matkul', compact('matkul'));
    }

    public function dataKrs()
{
    $krs = Krs::with(['mahasiswa', 'matkul'])->get();
    return view('admin.data.krs', compact('krs'));
}

}

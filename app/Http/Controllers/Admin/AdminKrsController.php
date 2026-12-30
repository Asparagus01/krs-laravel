<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Krs;
use App\Models\User;
use App\Models\Matakuliah;

class AdminKrsController extends Controller
{
    public function index()
    {
        $krs = Krs::with(['user', 'matakuliah'])->get(); // pastikan relasi ada di model
        return view('admin.krs.index', compact('krs'));
    }

    public function edit(Krs $krs)
    {
        $users = User::where('role','mahasiswa')->get();
        $matkuls = Matakuliah::all();
        return view('admin.krs.edit', compact('krs','users','matkuls'));
    }

    public function update(Request $request, Krs $krs)
{
    $request->validate([
        'username' => 'required|exists:user,username',
        'kode_mk' => 'required|exists:matakuliah,kode_mk',
        'status' => 'required|in:menunggu,disetujui,ditolak'
    ]);

    $krs->update([
        'username' => $request->username,
        'kode_mk' => $request->kode_mk,
        'status' => $request->status,
    ]);

    return redirect()->route('admin.krs.index')->with('success','KRS berhasil diupdate.');
}
public function destroy(Krs $krs)
{
    $krs->delete();
    return redirect()->route('admin.krs.index')->with('success','KRS berhasil dihapus.');
}

}

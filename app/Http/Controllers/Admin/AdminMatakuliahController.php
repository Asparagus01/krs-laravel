<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Matakuliah;

class AdminMatakuliahController extends Controller
{
    public function index()
    {
        $matkul = Matakuliah::all();
        return view('admin.matkul.index', compact('matkul'));
    }

    public function create()
    {
        return view('admin.matkul.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'kode_mk' => 'required|unique:matakuliah,kode_mk',
        'nama_mk' => 'required',
        'sks' => 'required|integer'
    ]);

    Matakuliah::create($request->all());

    return redirect()->route('admin.matakuliah.index')->with('success', 'Mata Kuliah berhasil ditambahkan.');
}

// Gunakan kode_mk sebagai route model binding
public function edit($kode_mk)
{
    $matkul = Matakuliah::findOrFail($kode_mk);
    return view('admin.matkul.edit', compact('matkul'));
}

public function update(Request $request, $kode_mk)
{
    $matkul = Matakuliah::findOrFail($kode_mk);

    $request->validate([
        'kode_mk' => 'required|unique:matakuliah,kode_mk,' . $matkul->kode_mk . ',kode_mk',
        'nama_mk' => 'required',
        'sks' => 'required|integer'
    ]);

    $matkul->update($request->all());

    return redirect()->route('admin.matakuliah.index')->with('success', 'Mata Kuliah berhasil diupdate.');
}

public function destroy($kode_mk)
{
    $matkul = Matakuliah::findOrFail($kode_mk);
    $matkul->delete();

    return redirect()->route('admin.matakuliah.index')->with('success', 'Mata Kuliah berhasil dihapus.');
}

}
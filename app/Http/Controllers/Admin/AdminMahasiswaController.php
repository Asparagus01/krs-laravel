<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdminMahasiswaController extends Controller
{
    // Tampilkan semua mahasiswa
    public function index()
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    // Form tambah mahasiswa
    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    // Simpan mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:user,username',
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:user,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'username' => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'mahasiswa',
        ]);

        return redirect()->route('admin.mahasiswa.index')
                         ->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    // Form edit mahasiswa
    public function edit($id)
    {
        $mahasiswa = User::findOrFail($id);
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    // Update mahasiswa
    public function update(Request $request, $id)
    {
        $mahasiswa = User::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required',
            'username' => 'required|unique:user,username,' . $mahasiswa->id_user . ',id_user',
            'email' => 'required|email|unique:user,email,' . $mahasiswa->id_user . ',id_user',
            'password' => 'nullable|min:6',
        ]);

        $mahasiswa->update([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $mahasiswa->password,
        ]);

        return redirect()->route('admin.mahasiswa.index')
                         ->with('success', 'Mahasiswa berhasil diupdate.');
    }

    // Hapus mahasiswa
    public function destroy($id)
    {
        $mahasiswa = User::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('admin.mahasiswa.index')
                         ->with('success', 'Mahasiswa berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdminDosenController extends Controller
{
    public function index()
    {
        $dosen = User::where('role', 'dosen')->get();
        return view('admin.dosen.index', compact('dosen'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:user,username',
        'email' => 'required|email|max:255|unique:user,email',
        'password' => 'required|string|min:6',
    ]);

    User::create([
        'nama_lengkap' => $request->nama_lengkap,
        'username' => $request->username,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => 'dosen',
    ]);

    return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil ditambahkan.');
}


    public function edit(User $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, User $dosen)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user,username,' . $dosen->id_user . ',id_user',
            'email' => 'required|email|max:255|unique:user,email,' . $dosen->id_user . ',id_user',
            'password' => 'nullable|string|min:6',
        ]);

        $dosen->update([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $dosen->password,
        ]);

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil diupdate.');
    }

    public function destroy(User $dosen)
    {
        $dosen->delete();
        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil dihapus.');
    }
}

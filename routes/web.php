<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDosenController;
use App\Http\Controllers\Admin\AdminMahasiswaController;
use App\Http\Controllers\Admin\AdminMatakuliahController;
use App\Http\Controllers\Admin\AdminKrsController;

// ============================
// Login & Auth
// ============================
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================
// Admin Routes
// ============================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function() {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Dosen CRUD
    Route::get('dosen', [AdminDosenController::class, 'index'])->name('admin.dosen.index');
    Route::get('dosen/create', [AdminDosenController::class, 'create'])->name('admin.dosen.create');
    Route::post('dosen', [AdminDosenController::class, 'store'])->name('admin.dosen.store');
    Route::get('dosen/{dosen}/edit', [AdminDosenController::class, 'edit'])->name('admin.dosen.edit');
    Route::put('dosen/{dosen}', [AdminDosenController::class, 'update'])->name('admin.dosen.update');
    Route::delete('dosen/{dosen}', [AdminDosenController::class, 'destroy'])->name('admin.dosen.destroy');

    // Mahasiswa CRUD
    Route::get('mahasiswa', [AdminMahasiswaController::class, 'index'])->name('admin.mahasiswa.index');
    Route::get('mahasiswa/create', [AdminMahasiswaController::class, 'create'])->name('admin.mahasiswa.create');
    Route::post('mahasiswa', [AdminMahasiswaController::class, 'store'])->name('admin.mahasiswa.store');
    Route::get('mahasiswa/{id}/edit', [AdminMahasiswaController::class, 'edit'])->name('admin.mahasiswa.edit');
    Route::put('mahasiswa/{id}', [AdminMahasiswaController::class, 'update'])->name('admin.mahasiswa.update');
    Route::delete('mahasiswa/{id}', [AdminMahasiswaController::class, 'destroy'])->name('admin.mahasiswa.destroy');

    // Matakuliah CRUD
    Route::get('matakuliah', [AdminMatakuliahController::class, 'index'])->name('admin.matakuliah.index');
    Route::get('matakuliah/create', [AdminMatakuliahController::class, 'create'])->name('admin.matakuliah.create');
    Route::post('matakuliah', [AdminMatakuliahController::class, 'store'])->name('admin.matakuliah.store');
    Route::get('matakuliah/{id}/edit', [AdminMatakuliahController::class, 'edit'])->name('admin.matakuliah.edit');
    Route::put('matakuliah/{id}', [AdminMatakuliahController::class, 'update'])->name('admin.matakuliah.update');
    Route::delete('matakuliah/{id}', [AdminMatakuliahController::class, 'destroy'])->name('admin.matakuliah.destroy');

    // KRS CRUD
    Route::get('krs', [AdminKrsController::class, 'index'])->name('admin.krs.index');
    Route::get('krs/create', [AdminKrsController::class, 'create'])->name('admin.krs.create');
    Route::post('krs', [AdminKrsController::class, 'store'])->name('admin.krs.store');
    Route::get('krs/{krs}/edit', [AdminKrsController::class, 'edit'])->name('admin.krs.edit');
    Route::put('krs/{krs}', [AdminKrsController::class, 'update'])->name('admin.krs.update');
    Route::delete('krs/{krs}', [AdminKrsController::class, 'destroy'])->name('admin.krs.destroy');
});

// ============================
// Dosen Routes
// ============================
Route::prefix('dosen')->middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dosen.dashboard');
    Route::get('/pengajuan', [DosenController::class, 'index'])->name('dosen.pengajuan');
    Route::post('/pengajuan/{id}/setujui', [DosenController::class, 'setujui'])->name('dosen.setujui');
    Route::post('/pengajuan/{id}/tolak', [DosenController::class, 'tolak'])->name('dosen.tolak');
});

// ============================
// Mahasiswa Routes
// ============================
Route::prefix('mahasiswa')->middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('mahasiswa.dashboard');
    Route::get('/ambil-krs', [MahasiswaController::class, 'ambilKRS'])->name('mahasiswa.ambil_krs');
    Route::post('/simpan-krs', [MahasiswaController::class, 'simpanKRS'])->name('mahasiswa.simpan_krs');
    Route::get('/tampil-krs', [MahasiswaController::class, 'tampilKRS'])->name('mahasiswa.tampil_krs');
    Route::get('/cetak-krs', [MahasiswaController::class, 'cetakKRS'])->name('mahasiswa.cetak_krs');
    Route::get('/profil', [MahasiswaController::class, 'showProfile'])->name('mahasiswa.profil');
});

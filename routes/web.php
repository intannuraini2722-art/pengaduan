<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RiwayatController;
use App\Http\Controllers\Admin\SaranController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Pengguna\PenggunaController;
use App\Http\Controllers\Pengguna\MenusaranController;
use App\Http\Controllers\Pengguna\ProsedurController;
use App\Http\Controllers\Pengguna\InputController;


use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman depan diarahkan ke Login
Route::get('/', [LandingController::class, 'landing'])->name('landing.home');

// Route untuk tamu (Guest) / Grup Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'prosesLogin'])->name('prosesLogin');

    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'prosesRegister'])->name('prosesRegister');
});

// Grup Authenticated (Sudah Login)
Route::middleware('auth:petugas,pelapor')->group(function () {

    // Bisa diakses siapa saja yang sudah login (admin maupun pengguna)
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // GRUP KHUSUS ADMIN
    Route::middleware(RoleMiddleware::class.':admin')->group(function () {
        Route::get('/admin2', [AdminController::class, 'index'] )->name('admin2.dashboard');

        Route::get('/admin2/pelapor', [UserController::class, 'pelapor'])->name('admin2.pelapor.tampil');
        Route::post('/admin2/pelapor/tambah', [UserController::class, 'storePelapor'])->name('admin2.pelapor.store');
        Route::put('/admin2/pelapor/update/{id_pelapor}', [UserController::class, 'updatePelapor'])->name('admin2.pelapor.update');
        Route::delete('/admin2/pelapor/{id_pelapor}', [UserController::class, 'destroyPelapor'])->name('admin2.pelapor.destroy');
        Route::get('/admin2/petugas', [UserController::class, 'petugas'])->name('admin2.petugas.tampil');
        Route::post('/admin2/petugas/tambah', [UserController::class, 'storePetugas'])->name('admin2.petugas.store');
        Route::put('/admin2/petugas/update/{id_petugas}', [UserController::class, 'updatePetugas'])->name('admin2.petugas.update');
        Route::delete('/admin2/petugas/{id_petugas}', [UserController::class, 'destroyPetugas'])->name('admin2.petugas.destroy');

        Route::get('/admin2/kategori', [KategoriController::class, 'index'])->name('admin2.kategori.tampil');
        Route::post('/admin2/kategori/tambah', [KategoriController::class, 'store'])->name('admin2.kategori.store');
        Route::put('/admin2/kategori/update/{id_kategori}', [KategoriController::class, 'update'])->name('admin2.kategori.update');
        Route::delete('/admin2/kategori/{id_kategori}', [KategoriController::class, 'destroy'])->name('admin2.kategori.destroy');

        Route::get('/admin2/lokasi', [LokasiController::class, 'index'])->name('admin2.lokasi.tampil');
        Route::post('/admin2/lokasi/tambah', [LokasiController::class, 'store'])->name('admin2.lokasi.store');
        Route::put('/admin2/lokasi/update/{id_lokasi}', [LokasiController::class, 'update'])->name('admin2.lokasi.update');
        Route::delete('/admin2/lokasi/{id_lokasi}', [LokasiController::class, 'destroy'])->name('admin2.lokasi.destroy');

        Route::get('/admin2/pengaduan', [PengaduanController::class, 'index'])->name('admin2.pengaduan.tampil');
        Route::get('/admin2/pengaduan/detail/{id_detail}', [PengaduanController::class, 'detail'])->name('admin2.pengaduan.detail');
        Route::post('/admin2/tanggapan/{id_detail}', [PengaduanController::class, 'storeTanggapan'])->name('admin2.tanggapan.store');

        Route::get('/admin2/riwayat', [RiwayatController::class, 'index'])->name('admin2.riwayat.tampil');
        Route::get('/admin2/riwayat/detail/{id_pengaduan}', [RiwayatController::class, 'detail'])->name('admin2.riwayat.detail');
        
        Route::get('/admin2/saran', [SaranController::class, 'index'])->name('admin2.saran.tampil');
        Route::get('/admin2/laporan', [LaporanController::class, 'index'])->name('admin2.laporan.tampil');
        Route::get('/admin2/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    });

    // GRUP KHUSUS PENGGUNA
    Route::middleware(RoleMiddleware::class.':pengguna')->group(function () {
        Route::get('/pengguna/dashboard', [PenggunaController::class, 'index'])->name('pengguna.dashboard');

        Route::get('/pengguna/pengaduan', [InputController::class, 'index'])->name('pengguna.input_pengaduan');
        Route::post('/pengguna/pengaduan/store', [InputController::class, 'store'])->name('admin2.pengaduan.store');
        Route::get('/pengguna/history', [InputController::class, 'history'])->name('pengguna.history');
        Route::get('/pengguna/pengaduan/{id}', [InputController::class, 'detail'])->name('pengguna.pengaduan.detail');
        Route::post('/pengguna/pengaduan/{id}/tanggapan', [InputController::class, 'storeTanggapan'])->name('pengguna.tanggapan.store');
        
        Route::get('/pengguna/saran', [MenusaranController::class, 'index'])->name('pengguna.input_saran');
        Route::post('/pengguna/saran/store', [MenusaranController::class, 'store'])->name('pengguna.saran.store');
        Route::get('/pengguna/riwayat', [MenusaranController::class, 'riwayat'])->name('pengguna.riwayat');
    });
});


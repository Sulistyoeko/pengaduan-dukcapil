<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Petugas\PenangananController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\DisposisiController;

/*
|--------------------------------------------------------------------------
| Rute Publik (tanpa login) - Masyarakat
|--------------------------------------------------------------------------
*/
Route::get('/', [PengaduanController::class, 'landing'])->name('home');
Route::get('/pengaduan/buat', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

Route::get('/lacak', [TrackingController::class, 'form'])->name('tracking.form');
Route::post('/lacak', [TrackingController::class, 'cek'])->name('tracking.cek');
Route::get('/lacak/{kode_tiket}', [TrackingController::class, 'show'])->name('tracking.show');
Route::post('/lacak/{kode_tiket}/feedback', [TrackingController::class, 'feedback'])->name('tracking.feedback');

/*
|--------------------------------------------------------------------------
| Autentikasi (login untuk Petugas / Admin / Kepala Dinas)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Rute Terproteksi (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- Petugas & Admin: penanganan pengaduan ---
    Route::middleware('role:petugas,admin')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/pengaduan', [PenangananController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [PenangananController::class, 'show'])->name('pengaduan.show');
        Route::post('/pengaduan/{pengaduan}/verifikasi', [PenangananController::class, 'verifikasi'])->name('pengaduan.verifikasi');
        Route::post('/pengaduan/{pengaduan}/status', [PenangananController::class, 'updateStatus'])->name('pengaduan.status');
        Route::post('/pengaduan/{pengaduan}/tanggapan', [PenangananController::class, 'tanggapan'])->name('pengaduan.tanggapan');
        Route::post('/pengaduan/{pengaduan}/selesai', [PenangananController::class, 'selesai'])->name('pengaduan.selesai');
    });

    // --- Admin: master data & disposisi ---
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('kategori', KategoriController::class);
        Route::post('/pengaduan/{pengaduan}/disposisi', [DisposisiController::class, 'store'])->name('pengaduan.disposisi');
    });

    // --- Kepala Dinas: laporan & statistik ---
    Route::middleware('role:kepala_dinas,admin')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/export', [LaporanController::class, 'export'])->name('export');
    });
});

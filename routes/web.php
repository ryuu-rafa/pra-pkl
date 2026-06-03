<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

// Guest (belum login)
Route::middleware('guest')->group(function () {
    // Rute untuk menampilkan form login dan memproses login
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated (sudah login)
Route::middleware('auth')->group(function () {
    // Rute yang memerlukan autentikasi
    // '/' dan '/dashboard' menunjuk ke Controller yang sama untuk menampilkan ringkasan
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Logout menggunakan POST untuk mencegah CSRF pada link GET
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin only
    Route::middleware('admin')->group(function () {
        // Resource controller untuk data peminjam hanya untuk tampilan (data diisi dari seeder)
        Route::resource('peminjam', PeminjamController::class)->only(['index', 'show']);
        Route::resource('peralatan', PeralatanController::class);
    });

    // All users
    // Semua user (admin dan user biasa) dapat mengakses peminjaman,
    // controller akan membatasi akses CRUD sesuai role/ownership
    Route::resource('peminjaman', PeminjamanController::class);
    // Route untuk menandai peminjaman sebagai dikembalikan
    Route::patch('/peminjaman/{id}/kembali', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembali');

    // Export (CSV dan HTML untuk print PDF)
    Route::get('/export/peminjaman/excel', [ExportController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/peminjaman/pdf', [ExportController::class, 'exportPdf'])->name('export.pdf');
});

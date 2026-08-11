<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\TarifController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Pemasukan: Pemilik input, Bagian Keuangan verifikasi. Keduanya bisa lihat listnya.
    Route::get('/pemasukan', [PemasukanController::class, 'index'])->name('pemasukan.index');

    Route::middleware('role:pemilik')->group(function () {
        Route::get('/pemasukan/create', [PemasukanController::class, 'create'])->name('pemasukan.create');
        Route::post('/pemasukan', [PemasukanController::class, 'store'])->name('pemasukan.store');
        Route::get('/pemasukan/{pemasukan}/edit', [PemasukanController::class, 'edit'])->name('pemasukan.edit');
        Route::put('/pemasukan/{pemasukan}', [PemasukanController::class, 'update'])->name('pemasukan.update');
    });

    Route::middleware('role:bagian_keuangan')->group(function () {
        Route::post('/pemasukan/{pemasukan}/verifikasi', [PemasukanController::class, 'verifikasi'])->name('pemasukan.verifikasi');
        Route::post('/pemasukan/{pemasukan}/tolak', [PemasukanController::class, 'tolak'])->name('pemasukan.tolak');

        Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
        Route::get('/pengeluaran/create', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
        Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');

        Route::get('/penggajian', [PenggajianController::class, 'index'])->name('penggajian.index');
        Route::get('/penggajian/proses', [PenggajianController::class, 'create'])->name('penggajian.create');
        Route::post('/penggajian', [PenggajianController::class, 'store'])->name('penggajian.store');

        Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
        Route::get('/tarif/{tarif}/edit', [TarifController::class, 'edit'])->name('tarif.edit');
        Route::put('/tarif/{tarif}', [TarifController::class, 'update'])->name('tarif.update');
    });

    // Laporan bisa diakses Pemilik maupun Bagian Keuangan.
    Route::get('/laporan/pemasukan', [LaporanController::class, 'pemasukan'])->name('laporan.pemasukan');
    Route::get('/laporan/pengeluaran', [LaporanController::class, 'pengeluaran'])->name('laporan.pengeluaran');
    Route::get('/laporan/penggajian', [LaporanController::class, 'penggajian'])->name('laporan.penggajian');
});

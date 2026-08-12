<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KasbonController;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');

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
        Route::post('/penggajian/{periode}/konfirmasi', [PenggajianController::class, 'konfirmasi'])->name('penggajian.konfirmasi');

        Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
        Route::post('/tarif', [TarifController::class, 'store'])->name('tarif.store');
        Route::get('/tarif/{tarif}/edit', [TarifController::class, 'edit'])->name('tarif.edit');
        Route::put('/tarif/{tarif}', [TarifController::class, 'update'])->name('tarif.update');

        // Master Karyawan
        Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
        Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
        Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
        Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
        Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');

        // Kasbon Karyawan
        Route::get('/kasbon', [KasbonController::class, 'index'])->name('kasbon.index');
        Route::get('/kasbon/create', [KasbonController::class, 'create'])->name('kasbon.create');
        Route::post('/kasbon', [KasbonController::class, 'store'])->name('kasbon.store');
    });

    // Slip Gaji & Laporan bisa diakses Pemilik maupun Bagian Keuangan.
    Route::get('/penggajian/{periode}/slip', [PenggajianController::class, 'slip'])->name('penggajian.slip');
    Route::get('/laporan/pemasukan', [LaporanController::class, 'pemasukan'])->name('laporan.pemasukan');
    Route::get('/laporan/pengeluaran', [LaporanController::class, 'pengeluaran'])->name('laporan.pengeluaran');
    Route::get('/laporan/penggajian', [LaporanController::class, 'penggajian'])->name('laporan.penggajian');
});

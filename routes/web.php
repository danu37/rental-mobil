<?php

use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\PenyewaanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Penyewa\SewaController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::prefix('admin')->middleware('cek.login:admin')->group(function () {
    Route::get('/dashboard', [MobilController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/mobil', [MobilController::class, 'index'])->name('admin.mobil');
    Route::get('/mobil/tambah', [MobilController::class, 'create'])->name('admin.mobil.tambah');
    Route::post('/mobil/simpan', [MobilController::class, 'store'])->name('admin.mobil.simpan');
    Route::get('/mobil/edit/{id}', [MobilController::class, 'edit'])->name('admin.mobil.edit');
    Route::put('/mobil/{id}', [MobilController::class, 'update'])->name('admin.mobil.update');
    Route::delete('/mobil/{id}', [MobilController::class, 'destroy'])->name('admin.mobil.hapus');
    Route::get('/penyewaan', [PenyewaanController::class, 'index'])->name('admin.penyewaan');
    Route::post('/penyewaan/sewa', [PenyewaanController::class, 'store'])->name('admin.penyewaan.sewa');
});

Route::prefix('penyewa')->middleware('cek.login:penyewa')->group(function () {
    Route::get('/dashboard', [SewaController::class, 'index'])->name('penyewa.dashboard');
    Route::post('/sewa', [SewaController::class, 'sewa'])->name('penyewa.sewa');
    Route::get('/riwayat', [SewaController::class, 'riwayat'])->name('penyewa.riwayat');
    Route::get('/kembali/{id}', [SewaController::class, 'formKembali'])->name('penyewa.kembali');
    Route::patch('/kembali/{id}/proses', [SewaController::class, 'prosesKembali'])->name('penyewa.kembali.proses');
});

Route::get('/', fn () => redirect('/login'));

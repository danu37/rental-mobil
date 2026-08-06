<?php

use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\PenyewaanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Penyewa\SewaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/home', function () {
    return app(\App\Http\Controllers\HomeController::class)->index();
})->name('home');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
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
    Route::get('/booking', [BookingController::class, 'index'])->name('penyewa.booking-saya.index');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('penyewa.booking-saya.show');
    Route::post('/booking/{booking}/batalkan', [BookingController::class, 'batalkan'])->name('penyewa.booking-saya.batalkan');
    Route::post('/booking/{booking}/bayar', [BookingController::class, 'bayar'])->name('penyewa.booking-saya.bayar');
});


// Letakkan di luar group admin/penyewa, tapi tetap pakai middleware login
Route::middleware('cek.login')->group(function () {
    Route::get('/profil',           [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil/update',    [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password',  [ProfilController::class, 'updatePassword'])->name('profil.password');
});


Route::get('/', fn() => redirect('/home'));

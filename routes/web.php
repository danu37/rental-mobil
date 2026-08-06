<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\PenyewaanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Penyewa\SewaController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:register')
    ->name('register.store');

Route::prefix('admin')->middleware('cek.login:admin')->group(function () {
    Route::get('/dashboard', [MobilController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/mobil', [MobilController::class, 'index'])->name('admin.mobil');
    Route::get('/mobil/tambah', [MobilController::class, 'create'])->name('admin.mobil.tambah');
    Route::post('/mobil/simpan', [MobilController::class, 'store'])->name('admin.mobil.simpan');
    Route::get('/mobil/edit/{mobil}', [MobilController::class, 'edit'])->name('admin.mobil.edit');
    Route::put('/mobil/{mobil}', [MobilController::class, 'update'])->name('admin.mobil.update');
    Route::delete('/mobil/{mobil}', [MobilController::class, 'destroy'])->name('admin.mobil.hapus');
    Route::get('/penyewaan', [PenyewaanController::class, 'index'])->name('admin.penyewaan');
    Route::post('/penyewaan/sewa', [PenyewaanController::class, 'store'])->name('admin.penyewaan.sewa');
    Route::get('/booking', [AdminBookingController::class, 'index'])->name('admin.booking');
    Route::get('/booking/{booking}/bukti', [AdminBookingController::class, 'downloadBukti'])->name('admin.booking.bukti');
    Route::patch('/booking/{booking}/konfirmasi', [AdminBookingController::class, 'konfirmasi'])->name('admin.booking.konfirmasi');
    Route::patch('/booking/{booking}/mulai', [AdminBookingController::class, 'mulai'])->name('admin.booking.mulai');
    Route::patch('/booking/{booking}/batalkan', [AdminBookingController::class, 'batalkan'])->name('admin.booking.batalkan');
});

Route::prefix('penyewa')->middleware('cek.login:penyewa')->group(function () {
    Route::get('/dashboard', [SewaController::class, 'index'])->name('penyewa.dashboard');
    Route::get('/riwayat', [SewaController::class, 'riwayat'])->name('penyewa.riwayat');
    Route::get('/kembali/{id}', [SewaController::class, 'formKembali'])->name('penyewa.kembali');
    Route::patch('/kembali/{id}/proses', [SewaController::class, 'prosesKembali'])->name('penyewa.kembali.proses');
    Route::get('/booking', [BookingController::class, 'index'])->name('penyewa.booking-saya.index');
    Route::post('/booking', [BookingController::class, 'store'])->name('penyewa.booking.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('penyewa.booking-saya.show');
    Route::post('/booking/{booking}/batalkan', [BookingController::class, 'batalkan'])->name('penyewa.booking-saya.batalkan');
    Route::post('/booking/{booking}/bayar', [BookingController::class, 'bayar'])->name('penyewa.booking-saya.bayar');
});

// Letakkan di luar group admin/penyewa, tapi tetap pakai middleware login
Route::middleware('cek.login')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil/update', [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

Route::redirect('/', '/home');

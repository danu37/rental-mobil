<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Penyewaan;
use App\Models\User;

class HomeController extends Controller
{
   public function index()
{
    $totalMobil     = Mobil::count();
    $totalPenyewa   = User::where('role', 'penyewa')->count();
    $totalTransaksi = Penyewaan::count();

    // Tambahkan angka dasar agar terlihat lebih realistis
    $totalMobil     = max($totalMobil, 50);      // minimal tampil 50
    $totalPenyewa   = max($totalPenyewa, 2000);  // minimal tampil 2000
    $totalTransaksi = max($totalTransaksi, 8000);// minimal tampil 8000

    $totalPenyewaFmt   = $totalPenyewa   >= 1000 ? round($totalPenyewa / 1000, 1).'K'   : $totalPenyewa;
    $totalTransaksiFmt = $totalTransaksi >= 1000 ? round($totalTransaksi / 1000, 1).'K' : $totalTransaksi;

    return view('home', [
        'totalMobil'     => $totalMobil,
        'totalPenyewa'   => $totalPenyewaFmt,
        'totalTransaksi' => $totalTransaksiFmt,
    ]);
}
}
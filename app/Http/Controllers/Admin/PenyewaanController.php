<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenyewaanController extends Controller
{
    public function index()
    {
        $penyewaan = Penyewaan::with(['user', 'mobil'])->latest()->get();
        $penyewas = User::where('role', 'penyewa')
            ->orderBy('nama')
            ->get(['id_user', 'nama', 'username']);
        $mobils = Mobil::where('jumlah', '>', 0)
            ->where('kondisi', 'Baik')
            ->orderBy('nama_mobil')
            ->get(['id_mobil', 'nama_mobil', 'jumlah', 'harga_sewa']);

        return view('admin.penyewaan', compact('penyewaan', 'penyewas', 'mobils'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:user,id_user',
            'id_mobil' => 'required|exists:mobil,id_mobil',
            'jumlah_sewa' => 'required|integer|min:1',
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after:tanggal_sewa',
        ]);

        $penyewa = User::where('id_user', $request->id_user)
            ->where('role', 'penyewa')
            ->first();

        if (!$penyewa) {
            return back()->withInput()->with('error', 'User yang dipilih bukan penyewa.');
        }

        try {
            DB::transaction(function () use ($request) {
                $mobil = Mobil::where('id_mobil', $request->id_mobil)->lockForUpdate()->firstOrFail();
                $jumlahSewa = (int) $request->jumlah_sewa;

                if ($mobil->jumlah < $jumlahSewa) {
                    throw new \RuntimeException('Stok mobil tidak mencukupi untuk jumlah yang dipinjam.');
                }

                $mobil->decrement('jumlah', $jumlahSewa);

                Penyewaan::create([
                    'id_user' => (int) $request->id_user,
                    'id_mobil' => $mobil->id_mobil,
                    'jumlah_sewa' => $jumlahSewa,
                    'jumlah_kembali' => 0,
                    'tanggal_sewa' => $request->tanggal_sewa,
                    'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
                    'status' => 'aktif',
                    'denda' => 0,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal membuat transaksi sewa. Coba lagi.');
        }

        return redirect()->route('admin.penyewaan')->with('success', 'Transaksi sewa berhasil dibuat.');
    }
}

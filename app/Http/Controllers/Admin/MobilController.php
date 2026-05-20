<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MobilController extends Controller
{
    public function dashboard()
    {
        $totalMobil = Mobil::sum('jumlah');
        $totalDisewa = Penyewaan::where('status', 'aktif')->count();
        $totalSelesai = Penyewaan::where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->count();
        $totalDenda = Penyewaan::where('denda', '>', 0)->count();
        $penyewaan = Penyewaan::with(['user', 'mobil'])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalMobil',
            'totalDisewa',
            'totalSelesai',
            'totalDenda',
            'penyewaan'
        ));
    }

    public function index()
    {
        $mobils = Mobil::latest()->get();

        return view('admin.mobil.index', compact('mobils'));
    }

    public function create()
    {
        return view('admin.mobil.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mobil' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Rusak,Perawatan',
            'harga_sewa' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mobil', 'public');
        }

        Mobil::create($validated);

        return redirect()->route('admin.mobil')->with('success', 'Mobil berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);

        return view('admin.mobil.form', compact('mobil'));
    }

    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $validated = $request->validate([
            'nama_mobil' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Rusak,Perawatan',
            'harga_sewa' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($mobil->foto) {
                Storage::disk('public')->delete($mobil->foto);
            }

            $validated['foto'] = $request->file('foto')->store('mobil', 'public');
        }

        $mobil->update($validated);

        return redirect()->route('admin.mobil')->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);

        $masihDipakai = Penyewaan::where('id_mobil', $mobil->id_mobil)
            ->where('status', 'aktif')
            ->exists();

        if ($masihDipakai) {
            return redirect()->route('admin.mobil')
                ->with('error', 'Mobil masih dipakai dalam transaksi aktif dan tidak bisa dihapus.');
        }

        if ($mobil->foto) {
            Storage::disk('public')->delete($mobil->foto);
        }

        $mobil->delete();

        return redirect()->route('admin.mobil')->with('success', 'Mobil berhasil dihapus.');
    }
}

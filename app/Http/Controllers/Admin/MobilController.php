<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MobilController extends Controller
{
    public function dashboard()
    {
        // ── Stat Cards ──────────────────────────────────────────
        $totalMobil   = Mobil::sum('jumlah');
        $totalDisewa  = Penyewaan::where('status', 'aktif')->count();
        $totalSelesai = Penyewaan::where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->count();
        $totalDenda   = Penyewaan::where('denda', '>', 0)->count();

        // Jumlah unit dalam kondisi Perawatan (untuk donut chart)
        $mobilKondisiPerawatan = Mobil::where('kondisi', 'Perawatan')->sum('jumlah');

        // ── Pendapatan bulan ini ─────────────────────────────────
        $pendapatanBulanIni = Penyewaan::with('mobil')
            ->where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->get()
            ->sum(function ($p) {
                $harga  = optional($p->mobil)->harga_sewa ?? 0;
                $durasi = ($p->tanggal_sewa && $p->tanggal_kembali_rencana)
                    ? Carbon::parse($p->tanggal_sewa)->diffInDays($p->tanggal_kembali_rencana)
                    : 0;
                $jumlah = $p->jumlah_sewa ?? 1;
                return ($harga * $durasi * $jumlah) + ($p->denda ?? 0);
            });

        $pendapatanBulanLalu = Penyewaan::with('mobil')
            ->where('status', 'selesai')
            ->whereMonth('updated_at', now()->subMonth()->month)
            ->whereYear('updated_at', now()->subMonth()->year)
            ->get()
            ->sum(function ($p) {
                $harga  = optional($p->mobil)->harga_sewa ?? 0;
                $durasi = ($p->tanggal_sewa && $p->tanggal_kembali_rencana)
                    ? Carbon::parse($p->tanggal_sewa)->diffInDays($p->tanggal_kembali_rencana)
                    : 0;
                $jumlah = $p->jumlah_sewa ?? 1;
                return ($harga * $durasi * $jumlah) + ($p->denda ?? 0);
            });

        $trendPendapatan = $pendapatanBulanLalu > 0
            ? round((($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100)
            : 0;

        // ── Chart Bulanan (6 bulan terakhir) ─────────────────────
        $chartBulanan = collect();
        for ($i = 5; $i >= 0; $i--) {
            $tgl = now()->subMonths($i);
            $sewaBulan = Penyewaan::with('mobil')
                ->where('status', 'selesai')
                ->whereMonth('updated_at', $tgl->month)
                ->whereYear('updated_at', $tgl->year)
                ->get();

            $pendapatan = $sewaBulan->sum(function ($p) {
                $harga  = optional($p->mobil)->harga_sewa ?? 0;
                $durasi = ($p->tanggal_sewa && $p->tanggal_kembali_rencana)
                    ? Carbon::parse($p->tanggal_sewa)->diffInDays($p->tanggal_kembali_rencana)
                    : 0;
                $jumlah = $p->jumlah_sewa ?? 1;
                return ($harga * $durasi * $jumlah) + ($p->denda ?? 0);
            });

            $chartBulanan->push([
                'label'       => $tgl->translatedFormat('M'),  // Jan, Feb, dst
                'pendapatan'  => $pendapatan,
                'jumlah_sewa' => $sewaBulan->count(),
            ]);
        }

        // ── Tabel Penyewaan Terbaru ───────────────────────────────
        $penyewaan = Penyewaan::with(['user', 'mobil'])->latest()->take(8)->get();

        // ── Aktivitas Terbaru ─────────────────────────────────────
        $aktivitasTerbaru = Penyewaan::with(['user', 'mobil'])
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($p) {
                $tipe = $p->status;
                $keterangan = match ($p->status) {
                    'selesai'   => 'mengembalikan kendaraan',
                    'terlambat' => 'melewati batas waktu pengembalian',
                    'aktif'     => 'memulai penyewaan baru',
                    default     => 'membuat transaksi',
                };
                return [
                    'tipe'       => $tipe,
                    'penyewa'    => $p->user->username ?? 'Unknown',
                    'mobil'      => $p->mobil->nama_mobil ?? '-',
                    'keterangan' => $keterangan,
                    'waktu'      => $p->updated_at->diffForHumans(),
                ];
            });

        return view('admin.dashboard', compact(
            'totalMobil',
            'totalDisewa',
            'totalSelesai',
            'totalDenda',
            'mobilKondisiPerawatan',
            'pendapatanBulanIni',
            'trendPendapatan',
            'chartBulanan',
            'penyewaan',
            'aktivitasTerbaru'
        ));
    }

    // ── Kelola Mobil ─────────────────────────────────────────────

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
            'jumlah'     => 'required|integer|min:0',
            'kondisi'    => 'required|in:Baik,Rusak,Perawatan',
            'harga_sewa' => 'required|numeric|min:0',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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
            'jumlah'     => 'required|integer|min:0',
            'kondisi'    => 'required|in:Baik,Rusak,Perawatan',
            'harga_sewa' => 'required|numeric|min:0',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($mobil->foto) Storage::disk('public')->delete($mobil->foto);
            $validated['foto'] = $request->file('foto')->store('mobil', 'public');
        }

        $mobil->update($validated);

        return redirect()->route('admin.mobil')->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);

        $masihDipakai = Penyewaan::where('id_mobil', $mobil->id_mobil)
            ->where('status', 'aktif')->exists();

        if ($masihDipakai) {
            return redirect()->route('admin.mobil')
                ->with('error', 'Mobil masih dipakai dalam transaksi aktif dan tidak bisa dihapus.');
        }

        if ($mobil->foto) Storage::disk('public')->delete($mobil->foto);

        $mobil->delete();

        return redirect()->route('admin.mobil')->with('success', 'Mobil berhasil dihapus.');
    }
}
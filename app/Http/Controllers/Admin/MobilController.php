<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MobilRequest;
use App\Models\Booking;
use App\Models\Mobil;
use App\Models\Penyewaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MobilController extends Controller
{
    public function dashboard()
    {
        // ── Stat Cards ──────────────────────────────────────────
        $totalMobil = Mobil::sum('jumlah');
        $totalDisewa = Penyewaan::where('status', 'aktif')->count();
        $totalSelesai = Penyewaan::where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->count();
        $totalDenda = Penyewaan::where('denda', '>', 0)->count();

        // Jumlah unit dalam kondisi Perawatan (untuk donut chart)
        $mobilKondisiPerawatan = Mobil::where('kondisi', 'Perawatan')->sum('jumlah');

        // ── Pendapatan bulan ini ─────────────────────────────────
        $pendapatanBulanIni = Penyewaan::with('mobil')
            ->where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->get()
            ->sum(function ($p) {
                $harga = optional($p->mobil)->harga_sewa ?? 0;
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
                $harga = optional($p->mobil)->harga_sewa ?? 0;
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
                $harga = optional($p->mobil)->harga_sewa ?? 0;
                $durasi = ($p->tanggal_sewa && $p->tanggal_kembali_rencana)
                    ? Carbon::parse($p->tanggal_sewa)->diffInDays($p->tanggal_kembali_rencana)
                    : 0;
                $jumlah = $p->jumlah_sewa ?? 1;

                return ($harga * $durasi * $jumlah) + ($p->denda ?? 0);
            });

            $chartBulanan->push([
                'label' => $tgl->translatedFormat('M'),  // Jan, Feb, dst
                'pendapatan' => $pendapatan,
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
                    'selesai' => 'mengembalikan kendaraan',
                    'terlambat' => 'melewati batas waktu pengembalian',
                    'aktif' => 'memulai penyewaan baru',
                    default => 'membuat transaksi',
                };

                return [
                    'tipe' => $tipe,
                    'penyewa' => $p->user->username ?? 'Unknown',
                    'mobil' => $p->mobil->nama_mobil ?? '-',
                    'keterangan' => $keterangan,
                    'waktu' => $p->updated_at->diffForHumans(),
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

    public function store(MobilRequest $request)
    {
        $validated = $this->validatedMobil($request);
        $photo = $this->storePhoto($request);

        if ($photo) {
            $validated['foto'] = $photo;
        }

        Mobil::create($validated);

        return redirect()->route('admin.mobil')->with('success', 'Mobil berhasil ditambahkan.');
    }

    public function edit(Mobil $mobil)
    {
        return view('admin.mobil.form', compact('mobil'));
    }

    public function update(MobilRequest $request, Mobil $mobil)
    {
        $validated = $this->validatedMobil($request);
        $oldPhoto = $mobil->foto;
        $newPhoto = $this->storePhoto($request);

        if ($newPhoto) {
            $validated['foto'] = $newPhoto;
        }

        $mobil->update($validated);

        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('admin.mobil')
            ->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil)
    {
        $masihDipakai = Penyewaan::where('id_mobil', $mobil->id_mobil)
            ->whereIn('status', ['aktif', 'terlambat'])
            ->exists();

        $masihDibooking = Booking::where('mobil_id', $mobil->id_mobil)
            ->whereIn('status', ['pending', 'dikonfirmasi', 'berlangsung'])
            ->exists();

        if ($masihDipakai || $masihDibooking) {
            return redirect()->route('admin.mobil')
                ->with('error', 'Mobil masih digunakan dalam transaksi aktif atau booking berjalan.');
        }

        $photo = $mobil->foto;
        $mobil->delete();

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()->route('admin.mobil')->with('success', 'Mobil berhasil dihapus.');
    }

    private function validatedMobil(MobilRequest $request): array
    {
        return $request->validate([
            'nama_mobil' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'in:Baik,Rusak,Perawatan'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function storePhoto(Request $request): ?string
    {
        $file = $request->file('foto');
        if (! $file) {
            return null;
        }

        if (! $file->isValid() || ! $file->getRealPath()) {
            throw ValidationException::withMessages([
                'foto' => 'File foto tidak dapat dibaca. Silakan pilih foto lain.',
            ]);
        }

        $path = $file->store('mobil', 'public');
        if (! $path) {
            throw ValidationException::withMessages([
                'foto' => 'Foto gagal disimpan. Silakan coba lagi.',
            ]);
        }

        return $path;
    }
}

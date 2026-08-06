<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    /**
     * Tampilkan halaman profil
     */
    public function index()
    {
        $user = Auth::user();

        // ── Statistik berdasarkan role ──────────────────────────
        if ($user->role === 'admin') {
            $totalMobil = Mobil::count();
            $totalAktif = Penyewaan::where('status', 'aktif')->count();
            $totalTransaksi = Penyewaan::count();
            $totalSewa = 0;

            // Aktivitas terbaru untuk admin
            $aktivitas = $this->aktivitasAdmin();
        } else {
            $totalSewa = Penyewaan::where('id_user', $user->id_user)->count();
            $totalAktif = Penyewaan::where('id_user', $user->id_user)->where('status', 'aktif')->count();
            $totalMobil = 0;
            $totalTransaksi = 0;

            // Aktivitas terbaru untuk penyewa
            $aktivitas = $this->aktivitasPenyewa($user->id_user);
        }

        return view('admin.profil', compact(
            'user', 'totalMobil', 'totalAktif', 'totalTransaksi', 'totalSewa', 'aktivitas'
        ));
    }

    /**
     * Update username & email
     */
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:user,username,'.$user->id_user.',id_user',
            'email' => 'nullable|email|max:100|unique:user,email,'.$user->id_user.',id_user',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->username = trim($validated['username']);
        $user->email = $validated['email'] ?? null;

        $file = $request->file('foto');
        $oldPhoto = $user->foto;

        if ($file) {
            if (! $file->isValid() || ! $file->getRealPath()) {
                return back()->withInput()->withErrors([
                    'foto' => 'File foto tidak dapat dibaca. Silakan pilih foto lain.',
                ]);
            }

            $newPhoto = $file->store('profile', 'public');
            if (! $newPhoto) {
                return back()->withInput()->withErrors([
                    'foto' => 'Foto gagal disimpan. Silakan coba lagi.',
                ]);
            }

            $user->foto = $newPhoto;
        }

        $user->save();

        if ($file && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('profil')->with('success_profil', 'Profil berhasil diperbarui!');
    }

    /**
     * Ganti password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password_lama' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        if (! Hash::check($request->password_lama, $user->password)) {
            return back()->with('error_pw', 'Password lama tidak sesuai.');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('profil')->with('success_pw', 'Password berhasil diperbarui!');
    }

    // ── Helpers aktivitas ────────────────────────────────────────

    private function aktivitasAdmin(): array
    {
        $list = [];

        // 5 penyewaan terbaru
        $sewaan = Penyewaan::with(['user', 'mobil'])->latest()->take(5)->get();
        foreach ($sewaan as $s) {
            $terlambat = $s->status === 'terlambat';
            $selesai = $s->status === 'selesai';

            if ($terlambat) {
                $list[] = [
                    'pesan' => 'Memproses denda keterlambatan '.($s->user->username ?? '-'),
                    'waktu' => $s->updated_at->translatedFormat('d M · H:i'),
                    'icon' => 'fa-solid fa-triangle-exclamation',
                    'color' => '#e53e3e',
                    'bg' => 'rgba(229,62,62,.1)',
                ];
            } elseif ($selesai) {
                $list[] = [
                    'pesan' => 'Pengembalian mobil '.($s->mobil->nama_mobil ?? '-').' selesai',
                    'waktu' => $s->updated_at->translatedFormat('d M · H:i'),
                    'icon' => 'fa-solid fa-circle-check',
                    'color' => '#38a169',
                    'bg' => 'rgba(56,161,105,.1)',
                ];
            } else {
                $list[] = [
                    'pesan' => 'Membuat transaksi sewa untuk '.($s->user->username ?? '-'),
                    'waktu' => $s->created_at->translatedFormat('d M · H:i'),
                    'icon' => 'fa-solid fa-key',
                    'color' => '#f5a623',
                    'bg' => 'rgba(245,166,35,.12)',
                ];
            }
        }

        // 3 mobil terbaru ditambahkan
        $mobils = Mobil::latest()->take(3)->get();
        foreach ($mobils as $m) {
            $list[] = [
                'pesan' => 'Menambahkan '.$m->nama_mobil.' ke armada',
                'waktu' => $m->created_at->translatedFormat('d M · H:i'),
                'icon' => 'fa-solid fa-car',
                'color' => '#2a4a8a',
                'bg' => 'rgba(26,50,96,.1)',
            ];
        }

        // Urutkan berdasarkan waktu terbaru
        usort($list, fn ($a, $b) => strcmp($b['waktu'], $a['waktu']));

        return array_slice($list, 0, 6);
    }

    private function aktivitasPenyewa(int $userId): array
    {
        $list = [];
        $sewaan = Penyewaan::with('mobil')
            ->where('id_user', $userId)
            ->latest()->take(6)->get();

        foreach ($sewaan as $s) {
            if ($s->status === 'selesai') {
                $icon = 'fa-solid fa-circle-check';
                $color = '#38a169';
                $bg = 'rgba(56,161,105,.1)';
                $pesan = 'Mengembalikan '.($s->mobil->nama_mobil ?? '-');
            } elseif ($s->status === 'terlambat') {
                $icon = 'fa-solid fa-triangle-exclamation';
                $color = '#e53e3e';
                $bg = 'rgba(229,62,62,.1)';
                $pesan = 'Keterlambatan pengembalian '.($s->mobil->nama_mobil ?? '-');
            } else {
                $icon = 'fa-solid fa-key';
                $color = '#f5a623';
                $bg = 'rgba(245,166,35,.12)';
                $pesan = 'Menyewa '.($s->mobil->nama_mobil ?? '-');
            }

            $list[] = [
                'pesan' => $pesan,
                'waktu' => $s->created_at->translatedFormat('d M · H:i'),
                'icon' => $icon,
                'color' => $color,
                'bg' => $bg,
            ];
        }

        return $list;
    }
}

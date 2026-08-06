<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReturnPenyewaanRequest;
use App\Models\Booking;
use App\Models\Mobil;
use App\Models\Penyewaan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SewaController extends Controller
{
    public function index()
    {
        $mobils = Mobil::where('jumlah', '>', 0)
            ->where('kondisi', 'Baik')
            ->latest()
            ->get();

        return view('penyewa.dashboard', compact('mobils'));
    }

    public function riwayat()
    {
        $riwayat = Penyewaan::with('mobil')
            ->where('id_user', Auth::id())
            ->latest()
            ->get();

        return view('penyewa.riwayat', compact('riwayat'));
    }

    public function formKembali($id)
    {
        $penyewaan = Penyewaan::with('mobil')
            ->where('id_sewa', $id)
            ->where('id_user', Auth::id())
            ->whereIn('status', ['aktif', 'terlambat'])
            ->firstOrFail();

        $tanggalHariIni = Carbon::today();
        $tanggalKembaliRencana = $penyewaan->tanggal_kembali_rencana;
        $tarifDendaHari = 100000;
        $sisaUnit = max(0, (int) $penyewaan->jumlah_sewa - (int) $penyewaan->jumlah_kembali);

        if ($sisaUnit < 1) {
            return redirect()->route('penyewa.riwayat')->with('error', 'Sewa ini sudah dikembalikan.');
        }

        $hariTerlambat = 0;
        if ($tanggalKembaliRencana && $tanggalHariIni->gt($tanggalKembaliRencana)) {
            $hariTerlambat = $tanggalHariIni->diffInDays($tanggalKembaliRencana);
        }

        $totalHari = $penyewaan->tanggal_sewa && $tanggalKembaliRencana
            ? max(1, $penyewaan->tanggal_sewa->diffInDays($tanggalKembaliRencana))
            : 1;
        $totalBiaya = $totalHari * ($penyewaan->jumlah_sewa ?? 1) * ($penyewaan->mobil->harga_sewa ?? 0);
        $estimasiDenda = $hariTerlambat * $tarifDendaHari * $sisaUnit;

        return view('penyewa.kembali', compact(
            'penyewaan',
            'tanggalHariIni',
            'tanggalKembaliRencana',
            'hariTerlambat',
            'totalHari',
            'totalBiaya',
            'estimasiDenda',
            'tarifDendaHari',
            'sisaUnit'
        ));
    }

    public function prosesKembali(ReturnPenyewaanRequest $request, $id)
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $penyewaan = Penyewaan::where('id_sewa', $id)
                    ->where('id_user', Auth::id())
                    ->whereIn('status', ['aktif', 'terlambat'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $tanggalAktual = Carbon::parse($request->tanggal_kembali_aktual);
                if ($penyewaan->tanggal_sewa && $tanggalAktual->lt($penyewaan->tanggal_sewa)) {
                    throw new \RuntimeException('Tanggal pengembalian tidak boleh sebelum tanggal sewa.');
                }

                $mobil = Mobil::where('id_mobil', $penyewaan->id_mobil)->lockForUpdate()->firstOrFail();

                $jumlahKembali = (int) $request->jumlah_kembali;
                $sisaSebelum = max(0, (int) $penyewaan->jumlah_sewa - (int) $penyewaan->jumlah_kembali);
                if ($jumlahKembali > $sisaSebelum) {
                    throw new \RuntimeException('Jumlah pengembalian melebihi sisa pinjaman.');
                }

                $hariTerlambat = 0;
                if ($penyewaan->tanggal_kembali_rencana && $tanggalAktual->gt($penyewaan->tanggal_kembali_rencana)) {
                    $hariTerlambat = $tanggalAktual->diffInDays($penyewaan->tanggal_kembali_rencana);
                }
                $dendaTambah = $hariTerlambat * 100000 * $jumlahKembali;

                $mobil->increment('jumlah', $jumlahKembali);

                $jumlahKembaliBaru = (int) $penyewaan->jumlah_kembali + $jumlahKembali;
                $sisaSesudah = max(0, (int) $penyewaan->jumlah_sewa - $jumlahKembaliBaru);

                $statusBaru = 'aktif';
                $tanggalAktualSimpan = null;
                if ($sisaSesudah === 0) {
                    $statusBaru = $hariTerlambat > 0 ? 'terlambat' : 'selesai';
                    $tanggalAktualSimpan = $tanggalAktual->toDateString();
                } elseif ($hariTerlambat > 0) {
                    $statusBaru = 'terlambat';
                }

                $penyewaan->update([
                    'jumlah_kembali' => $jumlahKembaliBaru,
                    'denda' => (int) $penyewaan->denda + $dendaTambah,
                    'status' => $statusBaru,
                    'tanggal_kembali_aktual' => $tanggalAktualSimpan,
                ]);

                if ($penyewaan->booking_id && $sisaSesudah === 0) {
                    Booking::whereKey($penyewaan->booking_id)->update(['status' => 'selesai']);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal memproses pengembalian. Coba lagi.');
        }

        return redirect()->route('penyewa.riwayat')->with('success', 'Pengembalian berhasil diproses.');
    }
}

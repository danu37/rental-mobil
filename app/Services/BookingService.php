<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Mobil;
use App\Models\Penyewaan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function create(int $userId, array $data): Booking
    {
        return DB::transaction(function () use ($userId, $data) {
            $mobil = Mobil::whereKey($data['mobil_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($mobil->kondisi !== 'Baik') {
                throw new \RuntimeException('Mobil sedang tidak dapat dibooking.');
            }

            $jumlahSewa = (int) $data['jumlah_sewa'];
            if ($mobil->jumlah < $jumlahSewa) {
                throw new \RuntimeException('Stok mobil tidak mencukupi.');
            }

            $hari = max(1, Carbon::parse($data['tanggal_mulai'])
                ->diffInDays(Carbon::parse($data['tanggal_selesai'])));

            $mobil->decrement('jumlah', $jumlahSewa);

            return Booking::create([
                'user_id' => $userId,
                'mobil_id' => $mobil->id_mobil,
                'jumlah_sewa' => $jumlahSewa,
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'total_harga' => $hari * $jumlahSewa * $mobil->harga_sewa,
                'status' => 'pending',
            ]);
        });
    }

    public function cancel(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking = Booking::whereKey($booking->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($booking->status, ['pending', 'dikonfirmasi'], true)) {
                throw new \RuntimeException('Booking ini sudah tidak bisa dibatalkan.');
            }

            $mobil = Mobil::whereKey($booking->mobil_id)->lockForUpdate()->first();
            if ($mobil) {
                $mobil->increment('jumlah', $booking->jumlah_sewa);
            }

            $booking->update(['status' => 'dibatalkan']);
        });
    }

    public function start(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking = Booking::whereKey($booking->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->status !== 'dikonfirmasi') {
                throw new \RuntimeException('Booking harus dikonfirmasi sebelum dimulai.');
            }

            if (today()->lt($booking->tanggal_mulai)) {
                throw new \RuntimeException('Booking belum memasuki tanggal mulai.');
            }

            Penyewaan::create([
                'id_user' => $booking->user_id,
                'id_mobil' => $booking->mobil_id,
                'booking_id' => $booking->id,
                'jumlah_sewa' => $booking->jumlah_sewa,
                'jumlah_kembali' => 0,
                'tanggal_sewa' => $booking->tanggal_mulai,
                'tanggal_kembali_rencana' => $booking->tanggal_selesai,
                'status' => 'aktif',
                'denda' => 0,
            ]);

            $booking->update(['status' => 'berlangsung']);
        });
    }
}

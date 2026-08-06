<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'mobil'])->latest()->get();

        return view('admin.booking', compact('bookings'));
    }

    public function konfirmasi(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking pending yang dapat dikonfirmasi.');
        }

        if (! $booking->bukti_bayar) {
            return back()->with('error', 'Booking belum memiliki bukti pembayaran.');
        }

        $booking->update(['status' => 'dikonfirmasi']);

        return back()->with('success', 'Booking berhasil dikonfirmasi.');
    }

    public function downloadBukti(Booking $booking)
    {
        $path = (string) $booking->bukti_bayar;
        $disk = null;

        if ($path && Str::startsWith($path, 'bukti-bayar/') && ! Str::contains($path, '..')) {
            if (Storage::disk('local')->exists($path)) {
                $disk = 'local';
            } elseif (Storage::disk('public')->exists($path)) {
                $disk = 'public';
            }
        }

        abort_if(! $disk, 404);

        return Storage::disk($disk)->download($path);
    }

    public function mulai(Booking $booking, BookingService $bookingService)
    {
        try {
            $bookingService->start($booking);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->with('error', 'Booking gagal dimulai.');
        }

        return back()->with('success', 'Booking dimulai dan masuk ke transaksi penyewaan.');
    }

    public function batalkan(Booking $booking, BookingService $bookingService)
    {
        try {
            $bookingService->cancel($booking);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->with('error', 'Booking gagal dibatalkan.');
        }

        return back()->with('success', 'Booking dibatalkan dan stok mobil dikembalikan.');
    }
}

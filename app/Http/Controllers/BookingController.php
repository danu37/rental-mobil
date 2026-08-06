<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UploadBookingPaymentRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    /**
     * Buat booking baru sekaligus reservasi stok mobil.
     */
    public function store(StoreBookingRequest $request, BookingService $bookingService)
    {
        $validated = $request->validated();

        try {
            $booking = $bookingService->create(auth()->id(), $validated);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Booking gagal dibuat. Silakan coba lagi.');
        }

        return redirect()->route('penyewa.booking-saya.show', $booking)
            ->with('success', 'Booking berhasil dibuat. Silakan upload bukti pembayaran.');
    }

    /**
     * Tampilkan daftar booking milik user yang sedang login.
     */
    public function index(Request $request)
    {
        $bookings = Booking::with('mobil')
            ->where('user_id', auth()->id())
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('penyewa.booking-saya', compact('bookings'));
    }

    /**
     * Tampilkan detail satu booking.
     */
    public function show(Booking $booking)
    {
        $this->authorizeOwner($booking);

        $booking->load('mobil');

        return view('penyewa.booking-detail', compact('booking'));
    }

    /**
     * Batalkan booking (hanya bisa selama masih pending / dikonfirmasi).
     */
    public function batalkan(Booking $booking, BookingService $bookingService)
    {
        $this->authorizeOwner($booking);

        try {
            $bookingService->cancel($booking);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->with('error', 'Booking gagal dibatalkan. Silakan coba lagi.');
        }

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Upload bukti pembayaran.
     */
    public function bayar(UploadBookingPaymentRequest $request, Booking $booking)
    {
        $this->authorizeOwner($booking);

        if (! in_array($booking->status, ['pending', 'dikonfirmasi'], true)) {
            return back()->with('error', 'Booking ini tidak bisa dibayar.');
        }

        $file = $request->file('bukti_bayar');
        if (! $file || ! $file->isValid() || ! $file->getRealPath()) {
            return back()->withInput()->withErrors([
                'bukti_bayar' => 'File bukti pembayaran tidak dapat dibaca. Silakan pilih file lain.',
            ]);
        }

        $path = $file->store('bukti-bayar', 'local');
        if (! $path) {
            return back()->withInput()->withErrors([
                'bukti_bayar' => 'Bukti pembayaran gagal disimpan. Silakan coba lagi.',
            ]);
        }

        $oldPath = $booking->bukti_bayar;

        $booking->update(['bukti_bayar' => $path]);

        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
            Storage::disk('public')->delete($oldPath);
        }

        return back()->with('success', 'Bukti pembayaran berhasil dikirim, menunggu verifikasi admin.');
    }

    /**
     * Pastikan booking yang diakses benar-benar milik user yang login.
     */
    private function authorizeOwner(Booking $booking): void
    {
        abort_if($booking->user_id !== auth()->id(), 403);
    }
}

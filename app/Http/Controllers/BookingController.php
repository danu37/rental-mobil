<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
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
    public function batalkan(Booking $booking)
    {
        $this->authorizeOwner($booking);

        if (! in_array($booking->status, ['pending', 'dikonfirmasi'])) {
            return back()->with('error', 'Booking ini sudah tidak bisa dibatalkan.');
        }

        $booking->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Upload bukti pembayaran.
     */
    public function bayar(Request $request, Booking $booking)
    {
        $this->authorizeOwner($booking);

        if (! in_array($booking->status, ['pending', 'dikonfirmasi'])) {
            return back()->with('error', 'Booking ini tidak bisa dibayar.');
        }

        $request->validate([
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        // Hapus bukti lama kalau ada, supaya file tidak menumpuk
        if ($booking->bukti_bayar) {
            Storage::disk('public')->delete($booking->bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $booking->update(['bukti_bayar' => $path]);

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

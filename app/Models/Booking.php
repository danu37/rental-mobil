<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mobil_id',
        'jumlah_sewa',
        'kode_booking',
        'tanggal_mulai',
        'tanggal_selesai',
        'total_harga',
        'status',
        'bukti_bayar',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'total_harga' => 'decimal:2',
        'jumlah_sewa' => 'integer',
    ];

    protected static function booted(): void
    {
        // Auto-generate kode_booking kalau belum diisi saat create
        static::creating(function (Booking $booking) {
            if (empty($booking->kode_booking)) {
                $booking->kode_booking = 'BK-'.strtoupper(Str::random(8));
            }
            if (empty($booking->status)) {
                $booking->status = 'pending';
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id', 'id_mobil');
    }

    public function penyewaan()
    {
        return $this->hasOne(Penyewaan::class, 'booking_id', 'id');
    }
}

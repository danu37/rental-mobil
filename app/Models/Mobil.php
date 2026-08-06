<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobil';

    protected $primaryKey = 'id_mobil';

    protected $fillable = [
        'nama_mobil',
        'jumlah',
        'kondisi',
        'harga_sewa',
        'foto',
    ];

    // Relasi: satu mobil punya banyak penyewaan
    public function penyewaan()
    {
        return $this->hasMany(Penyewaan::class, 'id_mobil', 'id_mobil');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'mobil_id', 'id_mobil');
    }

    // Accessor: ambil status dari MySQL FUNCTION status_mobil()
    public function getStatusAttribute(): string
    {
        return $this->jumlah <= 0 ? 'Tidak Tersedia' : 'Tersedia';
    }

    // Helper: format harga ke Rupiah
    public function getHargaFormatAttribute(): string
    {
        return 'Rp '.number_format($this->harga_sewa, 0, ',', '.');
    }
}

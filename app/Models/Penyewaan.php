<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';

    protected $primaryKey = 'id_sewa';

    protected $fillable = [
        'id_user',
        'id_mobil',
        'booking_id',
        'jumlah_sewa',
        'jumlah_kembali',
        'tanggal_sewa',
        'tanggal_kembali_rencana',
        'tanggal_kembali_aktual',
        'status',
        'denda',
    ];

    protected $casts = [
        'jumlah_sewa' => 'integer',
        'jumlah_kembali' => 'integer',
        'tanggal_sewa' => 'date',
        'tanggal_kembali_rencana' => 'date',
        'tanggal_kembali_aktual' => 'date',
    ];

    // ── Relasi ───────────────────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'id_mobil', 'id_mobil');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'id');
    }

    // ── Panggil PROCEDURE sewa_mobil() ───────────────────────────────
    public static function sewa(
        int $idUser,
        int $idMobil,
        int $jumlah,
        string $tanggalSewa,
        string $tanggalKembali
    ): void {
        DB::statement('CALL sewa_mobil(?, ?, ?, ?, ?)', [
            $idUser,
            $idMobil,
            $jumlah,
            $tanggalSewa,
            $tanggalKembali,
        ]);
    }

    // ── Panggil PROCEDURE kembalikan_mobil() ─────────────────────────
    public static function kembalikan(
        int $idSewa,
        string $tanggalAktual,
        int $tarifDendaHari = 100000   // default denda Rp 100.000/hari
    ): void {
        DB::statement('CALL kembalikan_mobil(?, ?, ?)', [
            $idSewa,
            $tanggalAktual,
            $tarifDendaHari,
        ]);
    }

    // ── Accessor: format denda ────────────────────────────────────────
    public function getDendaFormatAttribute(): string
    {
        return 'Rp '.number_format($this->denda, 0, ',', '.');
    }

    // ── Accessor: badge warna status ─────────────────────────────────
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'aktif' => 'badge-aktif',
            'selesai' => 'badge-selesai',
            'terlambat' => 'badge-terlambat',
            default => '',
        };
    }
}

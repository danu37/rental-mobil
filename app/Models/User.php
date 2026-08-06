<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $table = 'user';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'email',
        'foto',
        'google_id',
    ];

    protected $hidden = ['password'];

    // Relasi: satu user punya banyak penyewaan
    public function penyewaan()
    {
        return $this->hasMany(Penyewaan::class, 'id_user', 'id_user');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id', 'id_user');
    }
}

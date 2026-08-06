<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'penyewa';
    }

    public function rules(): array
    {
        return [
            'mobil_id' => ['required', 'integer', 'exists:mobil,id_mobil'],
            'jumlah_sewa' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
        ];
    }
}

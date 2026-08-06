<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePenyewaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'id_user' => ['required', 'integer', 'exists:user,id_user'],
            'id_mobil' => ['required', 'integer', 'exists:mobil,id_mobil'],
            'jumlah_sewa' => ['required', 'integer', 'min:1'],
            'tanggal_sewa' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after:tanggal_sewa'],
        ];
    }
}

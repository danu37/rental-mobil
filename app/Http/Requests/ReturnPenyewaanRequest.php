<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnPenyewaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'penyewa';
    }

    public function rules(): array
    {
        return [
            'tanggal_kembali_aktual' => ['required', 'date'],
            'jumlah_kembali' => ['required', 'integer', 'min:1'],
        ];
    }
}

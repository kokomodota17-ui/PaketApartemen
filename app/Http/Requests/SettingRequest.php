<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_apartemen' => ['required', 'string', 'max:100'],
            'alamat'         => ['nullable', 'string', 'max:255'],
            'kontak'         => ['nullable', 'string', 'max:50'],
            'batas_hari'     => ['required', 'integer', 'between:1,30'],
        ];
    }
}

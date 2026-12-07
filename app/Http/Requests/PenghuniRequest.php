<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenghuniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi ditangani middleware permission pada route
    }

    public function rules(): array
    {
        return [
            'nama'     => ['required', 'string', 'max:100'],
            'lantai'   => ['required', 'integer', 'between:1,20'],
            'no_pintu' => ['required', 'integer', 'between:1,20'],
            'no_hp'    => ['required', 'regex:/^[0-9]{8,15}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'     => 'Nama penghuni wajib diisi.',
            'lantai.required'   => 'Lantai wajib dipilih.',
            'lantai.between'    => 'Lantai harus antara 1 sampai 20.',
            'no_pintu.required' => 'No. pintu wajib dipilih.',
            'no_pintu.between'  => 'No. pintu harus antara 1 sampai 20.',
            'no_hp.required'    => 'No. HP wajib diisi.',
            'no_hp.regex'       => 'No. HP harus berupa angka (8-15 digit).',
        ];
    }
}

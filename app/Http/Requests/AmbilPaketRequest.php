<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AmbilPaketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['nama_pengambil' => ['required', 'string', 'max:100']];
    }

    public function messages(): array
    {
        return ['nama_pengambil.required' => 'Nama pengambil wajib diisi.'];
    }
}

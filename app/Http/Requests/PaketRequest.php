<?php

namespace App\Http\Requests;

use App\Models\Paket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_penghuni' => ['required', 'exists:penghuni,id'],
            'ekspedisi'   => ['required', Rule::in(Paket::EKSPEDISI)],
            'no_resi'     => ['required', 'string', 'max:100', 'unique:paket,no_resi'],
            'lokasi_rak'  => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_penghuni.required' => 'Penghuni wajib dipilih.',
            'id_penghuni.exists'   => 'Penghuni tidak ditemukan.',
            'ekspedisi.required'   => 'Ekspedisi wajib dipilih.',
            'no_resi.required'     => 'No. resi wajib diisi.',
            'no_resi.unique'       => 'No. resi sudah terdaftar.',
            'lokasi_rak.required'  => 'Lokasi rak wajib diisi.',
        ];
    }
}

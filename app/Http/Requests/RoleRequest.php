<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $role = $this->route('role');

        return [
            'name'          => ['required', 'alpha_dash', 'max:50', Rule::unique('roles', 'name')->ignore($role?->id)],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique'   => 'Nama role sudah ada.',
            'name.alpha_dash' => 'Nama role hanya boleh huruf, angka, strip, dan underscore.',
        ];
    }
}

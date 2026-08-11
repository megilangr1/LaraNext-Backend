<?php

namespace App\Http\Requests\Kecamatan;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreKecamatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_kecamatan' => ['required', 'string', 'max:10', 'unique:kecamatans,kode_kecamatan'],
            'nama_kecamatan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }
}

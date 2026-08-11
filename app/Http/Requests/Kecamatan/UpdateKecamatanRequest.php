<?php

namespace App\Http\Requests\Kecamatan;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKecamatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kecamatan = $this->route('kecamatan');

        return [
            'kode_kecamatan' => ['sometimes', 'required', 'string', 'max:10', Rule::unique('kecamatans', 'kode_kecamatan')->ignore($kecamatan->id)],
            'nama_kecamatan' => ['sometimes', 'required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }
}

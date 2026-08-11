<?php

namespace App\Http\Requests\Kelurahan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKelurahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kecamatan' => ['sometimes', 'required', 'uuid', Rule::exists('kecamatans', 'uuid')->whereNull('deleted_at')],
            'kode_kelurahan' => ['sometimes', 'required', 'string', 'max:10'],
            'nama_kelurahan' => ['sometimes', 'required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }
}

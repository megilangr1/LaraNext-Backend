<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KelurahanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'kode_kelurahan' => $this->kode_kelurahan,
            'nama_kelurahan' => $this->nama_kelurahan,
            'keterangan' => $this->keterangan,
            'kecamatan' => KecamatanResource::make($this->whenLoaded('kecamatan')),
            'nama_creator' => $this->nama_creator,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}

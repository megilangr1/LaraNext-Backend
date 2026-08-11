<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            // When Loaded Version 
            'roles' => $this->whenLoaded('roles', fn() => $this->roles->pluck('name')),

            // Manual When Loaded Version
            // 'roles' => $this->when(
            //     $this->relationLoaded('roles'),
            //     fn() => $this->roles->pluck('name')
            // ),

            'nama_creator' => $this->nama_creator,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

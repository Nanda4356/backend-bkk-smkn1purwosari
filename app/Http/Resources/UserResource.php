<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Key disesuaikan dengan yang dibaca dariApi() di index.vue (halaman Buat Akun).
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'created_at' => $this->created_at?->toDateString(),
            'perusahaan' => $this->whenLoaded(
                'perusahaan',
                fn () => $this->perusahaan
                    ? ['id' => $this->perusahaan->id, 'nama' => $this->perusahaan->nama]
                    : null
            ),
        ];
    }
}
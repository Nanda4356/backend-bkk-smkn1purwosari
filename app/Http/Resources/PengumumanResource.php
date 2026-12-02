<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PengumumanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'isi' => $this->isi,
            'target_pengguna' => $this->target_pengguna,
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'dipublikasikan' => 'Dipublikasikan',
                'diarsipkan' => 'Diarsipkan',
                default => 'Draft',
            },
            'tanggal_publikasi' => $this->tanggal_publikasi?->format('Y-m-d'),
            'terakhir_diperbarui' => $this->updated_at?->format('Y-m-d'),
            'dibuat_oleh' => $this->whenLoaded('pembuat', fn() => [
                'id' => $this->pembuat->id,
                'nama' => $this->pembuat->name,
            ]),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

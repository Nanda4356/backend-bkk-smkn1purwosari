<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LaporanPenempatanResource extends JsonResource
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
            'alumni_id' => $this->alumni_id,
            'perusahaan_id' => $this->perusahaan_id,
            'lamaran_id' => $this->lamaran_id,
            'jabatan' => $this->jabatan,
            'tanggal_mulai' => $this->tanggal_mulai,
            'status' => $this->status,
        ];
    }
}

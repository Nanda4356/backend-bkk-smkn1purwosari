<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LamaranResource extends JsonResource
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
            'lowongan_id' => $this->lowongan_id,
            'alumni_id' => $this->alumni_id,
            'surat_lamaran' => $this->surat_lamaran,
            'cv_path' => $this->cv_path,
            'status' => $this->status,
            'tanggal_lamaran' => $this->created_at?->toDateString(),
            'catatan_perusahaan' => $this->catatan_perusahaan,

            'alumni' => $this->whenLoaded('alumni', function () {
                return [
                    'nama' => $this->alumni?->nama,
                    'nisn' => $this->alumni?->nisn,
                    'jurusan' => $this->alumni?->jurusan,
                    'telp' => $this->alumni?->telp,
                    'no_telp' => $this->alumni?->no_telp,
                    'tahun_lulus' => $this->alumni?->tahun_lulus,
                ];
            }),

            'lowongan' => $this->whenLoaded('lowongan', function () {
                return [
                    'judul' => $this->lowongan?->judul,
                    'batas_lamaran' => $this->lowongan?->batas_lamaran,

                    'perusahaan' => $this->lowongan?->perusahaan
                        ? [
                            'nama' => $this->lowongan->perusahaan->nama,
                        ]
                        : null,
                ];
            }),
        ];
    }
}

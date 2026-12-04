<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AlumniResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $cvAda = $this->cv_path && Storage::disk('public')->exists($this->cv_path);

        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'nisn' => $this->nisn,
            'jurusan' => $this->jurusan,
            'tahun' => $this->tahun,
            'email' => $this->user?->email,
            'telp' => $this->telp,
            'alamat' => $this->alamat,
            'statusVerifikasi' => $this->status_verifikasi,
            'statusLabel' => [
                'menunggu' => 'Menunggu Verifikasi',
                'terverifikasi' => 'Terverifikasi',
                'perlu_perbaikan' => 'Perlu Perbaikan',
            ][$this->status_verifikasi] ?? $this->status_verifikasi,
            'sumberData' => $this->sumber_data,
            'verifikasi' => $this->diverifikasi_pada ? [
                'oleh' => $this->diverifikasi_oleh,
                'waktu' => $this->diverifikasi_pada->toIso8601String(),
            ] : null,
            'catatanPerbaikan' => $this->catatan_perbaikan,
            'perbaikan' => $this->diminta_pada ? [
                'oleh' => $this->diminta_oleh,
                'waktu' => $this->diminta_pada->toIso8601String(),
            ] : null,
            'perubahan' => $this->perubahan ?? [],
            'riwayat' => $this->whenLoaded('riwayat', fn() => $this->riwayat->map(fn($catatan) => [
                'aksi' => $catatan->aksi,
                'oleh' => $catatan->oleh,
                'alasan' => $catatan->alasan,
                'waktu' => $catatan->created_at?->toIso8601String(),
            ]), []),
            'cv' => $cvAda ? [
                'nama' => basename($this->cv_path),
                'ukuran' => $this->ukuranFile($this->cv_path),
                'url' => url(Storage::url($this->cv_path)),
            ] : null,
            'diperbarui' => $this->updated_at?->toDateString(),
        ];
    }

    private function ukuranFile(string $path): string
    {
        $byte = Storage::disk('public')->size($path);

        return $byte >= 1048576
            ? round($byte / 1048576, 1) . 'MB'
            : max(1, round($byte / 1024)) . 'KB';
    }
}
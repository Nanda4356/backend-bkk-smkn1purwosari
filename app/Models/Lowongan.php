<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    protected $table = 'lowongans';
    protected $fillable = ['perusahaan_id', 'judul', 'deskripsi', 'persyaratan', 'lokasi', 'tipe', 'gaji_min', 'gaji_maks', 'kuota', 'batas_lamaran', 'status'];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }
}

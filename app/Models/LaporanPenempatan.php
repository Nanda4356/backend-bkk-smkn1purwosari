<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanPenempatan extends Model
{
    protected $table = 'laporan_penempatans';
    protected $guarded = [];
    protected $fillable = ['alumni_id', 'perusahaan_id', 'lamaran_id', 'jabatan', 'tanggal_mulai', 'status'];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class);
    }
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    protected $table = 'perusahaans';
    protected $guarded = [];

    protected $casts = [
        'perubahan' => 'array',
        'diverifikasi_pada' => 'datetime',
        'diminta_pada' => 'datetime',
    ];

    public function jurusanData()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan', 'kode');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

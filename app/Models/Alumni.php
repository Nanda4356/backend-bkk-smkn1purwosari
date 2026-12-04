<?php

namespace App\Models;


use App\Models\AlumniRiwayat;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumnis';
    protected $guarded = [];

    protected $casts = [
        'perubahan' => 'array',
        'diverifikasi_pada' => 'datetime',
        'diminta_pada' => 'datetime',
    ];

    public function riwayat()
    {
        return $this->hasMany(AlumniRiwayat::class)->oldest();
    }

    public function jurusanData()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan', 'kode');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

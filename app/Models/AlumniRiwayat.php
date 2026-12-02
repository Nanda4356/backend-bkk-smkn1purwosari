<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniRiwayat extends Model
{
    protected $table = 'alumni_riwayat';
    protected $guarded = [];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class);
    }
}

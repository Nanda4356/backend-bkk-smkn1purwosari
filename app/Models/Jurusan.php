<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
protected $table = 'jurusans';
    protected $primaryKey = 'kode';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function alumni()
    {
        return $this->hasMany(Alumni::class, 'jurusan', 'kode');
    }
}

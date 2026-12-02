<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengumuman extends Model
{
 use HasFactory;

    protected $table = 'pengumumans';

    protected $fillable = [
        'judul',
        'isi',
        'target_pengguna',
        'status',
        'tanggal_publikasi',
        'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publikasi' => 'date:Y-m-d',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function scopeDipublikasikan($query)
    {
        return $query->where('status', 'dipublikasikan');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'mst_pengumuman';

    protected $fillable = [
        'nomor',
        'judul',
        'slug',
        'konten',
        'file_lampiran',
        'is_publish',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'is_publish' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function pembuat()
    {
        return $this->belongsTo(Pengguna::class, 'created_by', 'id_pengguna');
    }
}

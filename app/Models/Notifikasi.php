<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_pengguna',
        'judul',
        'isi',
        'is_read',
        'url',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}

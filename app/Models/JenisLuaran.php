<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisLuaran extends Model
{
    use HasFactory;

    protected $table = 'mst_jenis_luaran';
    protected $primaryKey = 'id_jenis_luaran';

    protected $fillable = [
        'nama_luaran',
        'kategori',
        'deskripsi',
        'is_aktif'
    ];
}

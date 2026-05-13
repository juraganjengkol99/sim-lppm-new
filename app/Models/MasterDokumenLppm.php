<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterDokumenLppm extends Model
{
    use HasFactory;

    protected $table = 'mst_dokumen_lppm';
    protected $primaryKey = 'id_dokumen';

    protected $fillable = [
        'judul_dokumen',
        'kategori',
        'tahun',
        'file_path',
        'url_eksternal',
        'deskripsi',
        'id_pengguna',
        'is_publik',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}

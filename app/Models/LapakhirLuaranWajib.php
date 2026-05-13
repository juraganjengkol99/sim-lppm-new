<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LapakhirLuaranWajib extends Model
{
    use HasFactory;

    protected $table = 'lapakhir_luaran_wajib';
    protected $primaryKey = 'id_luaran';

    protected $fillable = [
        'id_lapakhir',
        'status_artikel',
        'status_penulis',
        'nama_jurnal',
        'eissn',
        'lembaga_indeks',
        'url_jurnal',
        'judul_artikel',
        'file_dokumen',
        'file_naskah',
        'file_bukti_submit',
        'keterangan'
    ];

    public function laporanAkhir()
    {
        return $this->belongsTo(LaporanAkhir::class, 'id_lapakhir', 'id_lapakhir');
    }
}

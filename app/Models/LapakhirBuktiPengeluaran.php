<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LapakhirBuktiPengeluaran extends Model
{
    use HasFactory;

    protected $table = 'lapakhir_bukti_pengeluaran';
    protected $primaryKey = 'id_bukti';
    public $timestamps = false; // Karena hanya ada created_at

    protected $fillable = [
        'id_lapakhir',
        'deskripsi',
        'jumlah',
        'tanggal',
        'file_path',
        'created_at'
    ];

    public function laporanAkhir()
    {
        return $this->belongsTo(LaporanAkhir::class, 'id_lapakhir', 'id_lapakhir');
    }
}

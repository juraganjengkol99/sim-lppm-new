<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanHarianBerkas extends Model
{
    use HasFactory;

    protected $table = 'penelitian_catatan_harian_berkas';
    protected $primaryKey = 'id_berkas';
    public $timestamps = false; // Karena tabel ini hanya punya created_at di skema aslinya, atau biarkan laravel handle created_at

    protected $fillable = [
        'id_catatan',
        'nama_berkas',
        'file_path',
        'ukuran_file',
        'created_at'
    ];

    public function catatanHarian()
    {
        return $this->belongsTo(CatatanHarian::class, 'id_catatan', 'id_catatan');
    }
}

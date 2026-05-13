<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory;

    protected $table = 'mst_unit_kerja';
    protected $primaryKey = 'id_unit';

    protected $fillable = [
        'kode_unit',
        'nama_unit',
        'jenis_unit',
        'id_unit_induk',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'is_aktif' => 'boolean',
        ];
    }

    // ---------- Relasi ----------

    /**
     * Relasi ke Unit Kerja Induk (Self-referencing)
     */
    public function induk()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_induk', 'id_unit');
    }

    /**
     * Relasi ke Anak Unit Kerja (Self-referencing)
     */
    public function anak()
    {
        return $this->hasMany(UnitKerja::class, 'id_unit_induk', 'id_unit');
    }

    /**
     * Relasi ke Dosen
     */
    public function dosen()
    {
        return $this->hasMany(Dosen::class, 'id_unit', 'id_unit');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'mst_dosen';
    protected $primaryKey = 'id_dosen';

    protected $fillable = [
        'nidn',
        'nip',
        'nama_lengkap',
        'gelar_depan',
        'gelar_belakang',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'no_hp',
        'id_unit',
        'jabatan_fungsional',
        'pangkat_golongan',
        'pendidikan_terakhir',
        'sinta_id',
        'sinta_score_3yr',
        'sinta_score_overall',
        'h_index',
        'google_scholar_id',
        'scopus_id',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir'       => 'date',
            'is_aktif'            => 'boolean',
            'sinta_score_3yr'     => 'decimal:2',
            'sinta_score_overall' => 'decimal:2',
            'h_index'             => 'integer',
        ];
    }

    // ---------- Relasi ----------

    /**
     * Relasi ke Unit Kerja (Prodi/Fakultas)
     */
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit', 'id_unit');
    }

    /**
     * Relasi ke Pengguna (jika dosen ini memiliki akun login)
     */
    public function pengguna()
    {
        return $this->hasOne(Pengguna::class, 'id_dosen', 'id_dosen');
    }

    // ---------- Accessors ----------

    /**
     * Get nama lengkap beserta gelar.
     */
    public function getNamaGelarAttribute()
    {
        $nama = $this->nama_lengkap;
        if ($this->gelar_depan) {
            $nama = $this->gelar_depan . ' ' . $nama;
        }
        if ($this->gelar_belakang) {
            $nama = $nama . ', ' . $this->gelar_belakang;
        }
        return $nama;
    }
}

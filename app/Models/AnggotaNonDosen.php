<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaNonDosen extends Model
{
    use HasFactory;

    protected $table = 'penelitian_anggota_non_dosen';
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'id_proposal',
        'jenis', // MAHASISWA, ALUMNI, PRAKTISI
        'id_mahasiswa',
        'nama_lengkap',
        'nim_nik',
        'id_unit',
        'email',
        'no_hp',
        'peran',
        'tugas',
        'urutan'
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit', 'id_unit');
    }

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}

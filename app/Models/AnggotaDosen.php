<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaDosen extends Model
{
    use HasFactory;

    protected $table = 'penelitian_anggota_dosen';
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'id_proposal',
        'id_dosen',
        'peran',
        'urutan',
        'tugas'
    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id_dosen');
    }

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuaranPenelitian extends Model
{
    use HasFactory;

    protected $table = 'penelitian_kelompok_luaran';
    protected $primaryKey = 'id_klp_luaran';

    protected $fillable = [
        'id_proposal',
        'id_jenis_luaran',
        'target',
        'tahun_ke',
        'keterangan',
        'id_bidang_strategis'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function jenisLuaran()
    {
        return $this->belongsTo(JenisLuaran::class, 'id_jenis_luaran', 'id_jenis_luaran');
    }

    public function bidangStrategis()
    {
        return $this->belongsTo(BidangStrategis::class, 'id_bidang_strategis', 'id_strategis');
    }
}

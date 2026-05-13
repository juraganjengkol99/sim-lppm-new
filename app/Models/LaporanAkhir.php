<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanAkhir extends Model
{
    use HasFactory;

    protected $table = 'penelitian_laporan_akhir';
    protected $primaryKey = 'id_lapakhir';

    protected $fillable = [
        'id_proposal',
        'tahun_ke',
        'ringkasan',
        'keyword',
        'persentase_dana_terserap',
        'file_substansi',
        'file_poster',
        'url_video_profile',
        'status',
        'tanggal_submit'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function buktiPengeluaran()
    {
        return $this->hasMany(LapakhirBuktiPengeluaran::class, 'id_lapakhir', 'id_lapakhir');
    }

    public function luaranWajib()
    {
        return $this->hasMany(LapakhirLuaranWajib::class, 'id_lapakhir', 'id_lapakhir');
    }
}

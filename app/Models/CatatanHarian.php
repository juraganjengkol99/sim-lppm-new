<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanHarian extends Model
{
    use HasFactory;

    protected $table = 'penelitian_catatan_harian';
    protected $primaryKey = 'id_catatan';

    protected $fillable = [
        'id_proposal',
        'id_pengguna',
        'tanggal_kegiatan',
        'uraian_kegiatan',
        'persentase_kemajuan',
        'ketercapaian',
        'total_berkas_upload'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function berkas()
    {
        return $this->hasMany(CatatanHarianBerkas::class, 'id_catatan', 'id_catatan');
    }
}

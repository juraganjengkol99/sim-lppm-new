<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenPendukung extends Model
{
    use HasFactory;

    protected $table = 'penelitian_dokumen_pendukung';
    protected $primaryKey = 'id_dok_pendukung';

    protected $fillable = [
        'id_proposal',
        'jenis_dokumen',
        'url_artikel',
        'nama_jurnal',
        'file_path',
        'keterangan'
    ];

    public function proposal()
    {
        return $this->belongsTo(ProposalPenelitian::class, 'id_proposal', 'id_proposal');
    }
}

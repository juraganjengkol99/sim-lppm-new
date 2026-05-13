<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalPenelitian extends Model
{
    use HasFactory;

    protected $table = 'penelitian_proposal';
    protected $primaryKey = 'id_proposal';

    protected $fillable = [
        'kode_proposal',
        'judul',
        'id_skema',
        'id_tahun',
        'id_bidang_fokus',
        'id_rumpun_ilmu',
        'kelompok_skema',
        'ruang_lingkup',
        'tahun_usulan',
        'tahun_pelaksanaan',
        'lama_kegiatan',
        'tema_penelitian',
        'topik_penelitian',
        'target_tkt',
        'id_ketua',
        'sinta_id_ketua',
        'sinta_score_3yr_ketua',
        'sinta_score_overall_ketua',
        'h_index_ketua',
        'status',
        'tanggal_submit',
        'tanggal_didanai',
        'sk_path',
        'keterangan_status'
    ];

    protected function casts(): array
    {
        return [
            'tanggal_submit' => 'datetime',
            'tanggal_didanai' => 'date',
        ];
    }

    // --- Relasi Master ---
    public function skema()
    {
        return $this->belongsTo(Skema::class, 'id_skema', 'id_skema');
    }

    public function tahunAnggaran()
    {
        return $this->belongsTo(TahunAnggaran::class, 'id_tahun', 'id_tahun');
    }

    public function ketua()
    {
        return $this->belongsTo(Dosen::class, 'id_ketua', 'id_dosen');
    }

    public function bidangFokus()
    {
        return $this->belongsTo(BidangFokus::class, 'id_bidang_fokus', 'id_bidang');
    }

    public function rumpunIlmu()
    {
        return $this->belongsTo(RumpunIlmu::class, 'id_rumpun_ilmu', 'id_rumpun');
    }

    // --- Relasi Transaksi ---
    public function anggotaDosen()
    {
        return $this->hasMany(AnggotaDosen::class, 'id_proposal', 'id_proposal');
    }

    public function anggotaNonDosen()
    {
        return $this->hasMany(AnggotaNonDosen::class, 'id_proposal', 'id_proposal');
    }

    public function rab()
    {
        return $this->hasMany(RabPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function luaran()
    {
        return $this->hasMany(LuaranPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function substansi()
    {
        return $this->hasOne(SubstansiPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function kelompokRiset()
    {
        return $this->hasOne(KelompokRiset::class, 'id_proposal', 'id_proposal');
    }

    public function mitra()
    {
        return $this->hasMany(MitraPenelitian::class, 'id_proposal', 'id_proposal');
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenPendukung::class, 'id_proposal', 'id_proposal');
    }

    public function pencairan()
    {
        return $this->hasMany(DanaPencairan::class, 'id_proposal', 'id_proposal');
    }

    public function danaDiusulkan()
    {
        return $this->hasMany(DanaDiusulkan::class, 'id_proposal', 'id_proposal');
    }

    public function laporanAkhir()
    {
        return $this->hasOne(LaporanAkhir::class, 'id_proposal', 'id_proposal');
    }

    public function reviewerPenugasan()
    {
        return $this->hasMany(ReviewerPenugasan::class, 'id_proposal', 'id_proposal');
    }
}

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

    public function logStatus()
    {
        return $this->hasMany(PenelitianLogStatus::class, 'id_proposal', 'id_proposal')->orderBy('created_at', 'asc');
    }

    protected static function booted()
    {
        static::created(function ($proposal) {
            try {
                \App\Models\PenelitianLogStatus::create([
                    'id_proposal' => $proposal->id_proposal,
                    'status_lama' => null,
                    'status_baru' => 'DRAFT',
                    'id_pengguna' => auth()->id() ?? $proposal->id_ketua,
                    'keterangan' => 'Draft usulan proposal berhasil dibuat.'
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mencatat log status created: ' . $e->getMessage());
            }
        });

        static::updating(function ($proposal) {
            if ($proposal->isDirty('status')) {
                try {
                    $oldStatus = $proposal->getOriginal('status');
                    $newStatus = $proposal->status;
                    $keterangan = $proposal->keterangan_status;

                    if (empty($keterangan)) {
                        if ($oldStatus == 'DRAFT' && $newStatus == 'DIAJUKAN') {
                            $keterangan = 'Proposal diajukan oleh Ketua Pengusul.';
                        } elseif ($oldStatus == 'DIKEMBALIKAN' && $newStatus == 'DIREVIEW') {
                            $keterangan = 'Revisi proposal diajukan kembali oleh Ketua Pengusul.';
                        } elseif ($newStatus == 'DIREVIEW') {
                            $keterangan = 'Reviewer ditugaskan, proposal dalam proses penilaian.';
                        } elseif ($newStatus == 'SELESAI') {
                            $keterangan = 'Laporan akhir terverifikasi, usulan dinyatakan SELESAI.';
                        } else {
                            $keterangan = "Perubahan status proposal dari {$oldStatus} menjadi {$newStatus}.";
                        }
                    }

                    // 1. Simpan log status
                    \App\Models\PenelitianLogStatus::create([
                        'id_proposal' => $proposal->id_proposal,
                        'status_lama' => $oldStatus,
                        'status_baru' => $newStatus,
                        'id_pengguna' => auth()->id() ?? $proposal->id_ketua,
                        'keterangan' => $keterangan
                    ]);

                    // 2. Kirim Notifikasi Otomatis
                    $isPenelitian = $proposal->skema && $proposal->skema->jenis_skema === 'PENELITIAN';
                    
                    $dosenUrl = '#';
                    try {
                        $dosenUrl = $isPenelitian 
                            ? route('dosen.penelitian.usulan.show', $proposal->id_proposal) 
                            : route('dosen.pengabdian.usulan.show', $proposal->id_proposal);
                    } catch (\Exception $ex) {}

                    // A. Notifikasi ke Dosen Ketua Pengusul jika status diubah oleh Admin/Sistem
                    $dosenUser = \App\Models\Pengguna::where('id_dosen', $proposal->id_ketua)->first();
                    if ($dosenUser) {
                        $judulNotif = null;
                        $isiNotif = null;

                        if ($newStatus == 'DIREVIEW') {
                            $judulNotif = "Proposal Mulai Direview";
                            $isiNotif = "Proposal usulan Anda berjudul '" . \Illuminate\Support\Str::limit($proposal->judul, 60) . "' kini sedang dalam proses penilaian oleh Reviewer.";
                        } elseif ($newStatus == 'DISETUJUI') {
                            $judulNotif = "Usulan Proposal Disetujui (Didanai)!";
                            $isiNotif = "Selamat! Proposal usulan Anda berjudul '" . \Illuminate\Support\Str::limit($proposal->judul, 60) . "' telah DISETUJUI oleh LPPM untuk didanai.";
                        } elseif ($newStatus == 'DITOLAK') {
                            $judulNotif = "Pengumuman Status Usulan";
                            $isiNotif = "Proposal usulan Anda berjudul '" . \Illuminate\Support\Str::limit($proposal->judul, 60) . "' telah ditinjau dan dinyatakan DITOLAK (tidak didanai).";
                        } elseif ($newStatus == 'DIKEMBALIKAN') {
                            $judulNotif = "Revisi Usulan Proposal";
                            $isiNotif = "Proposal usulan Anda berjudul '" . \Illuminate\Support\Str::limit($proposal->judul, 60) . "' dikembalikan oleh LPPM untuk direvisi. Silakan periksa komentar.";
                        }

                        if ($judulNotif && $isiNotif) {
                            \App\Models\Notifikasi::create([
                                'id_pengguna' => $dosenUser->id_pengguna,
                                'judul' => $judulNotif,
                                'isi' => $isiNotif,
                                'is_read' => false,
                                'url' => $dosenUrl
                            ]);
                        }
                    }

                    // B. Notifikasi ke Admin/Operator jika Dosen men-submit (DRAFT -> DIAJUKAN)
                    if ($oldStatus == 'DRAFT' && $newStatus == 'DIAJUKAN') {
                        $admins = \App\Models\Pengguna::whereIn('role', ['ADMIN', 'OPERATOR'])->get();
                        foreach ($admins as $admin) {
                            \App\Models\Notifikasi::create([
                                'id_pengguna' => $admin->id_pengguna,
                                'judul' => "Usulan Baru Diajukan",
                                'isi' => "Proposal baru berjudul '" . \Illuminate\Support\Str::limit($proposal->judul, 60) . "' telah diajukan oleh " . ($proposal->ketua->nama_lengkap ?? 'Dosen') . ".",
                                'is_read' => false,
                                'url' => route('admin.penelitian.proposal.index')
                            ]);
                        }
                    }

                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Gagal mencatat log status atau notifikasi: ' . $e->getMessage());
                }
            }
        });
    }
}

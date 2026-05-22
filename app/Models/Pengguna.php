<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'mst_pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'username',
        'email',
        'password_hash',
        'role',
        'id_dosen',
        'id_mahasiswa',
        'id_unit',
        'nama_lengkap',
        'no_hp',
        'foto',
        'is_aktif',
        'last_login',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    /**
     * Password field mapping — Laravel auth uses 'password',
     * tabel menggunakan 'password_hash'.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    protected function casts(): array
    {
        return [
            'last_login'  => 'datetime',
            'is_aktif'    => 'boolean',
            'password_hash' => 'hashed',
        ];
    }

    // ---------- Relasi ----------

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen', 'id_dosen');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_mahasiswa');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit', 'id_unit');
    }

    // ---------- Helper ----------

    public function isAdmin(): bool        { return $this->role === 'ADMIN'; }
    public function isOperator(): bool     { return $this->role === 'OPERATOR'; }
    public function isDosen(): bool        { return $this->role === 'DOSEN'; }
    public function isReviewer(): bool     { return $this->isDosen() && \App\Models\ReviewerPenugasan::where('id_reviewer', $this->id_dosen)->exists(); }
    public function isMahasiswa(): bool    { return $this->role === 'MAHASISWA'; }
    public function isKeuangan(): bool     { return $this->role === 'KEUANGAN'; }
    public function isPimpinan(): bool     { return $this->role === 'PIMPINAN'; }
}

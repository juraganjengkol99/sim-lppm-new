<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_pengguna',
        'judul',
        'isi',
        'is_read',
        'url',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    protected static function booted()
    {
        static::created(function ($notifikasi) {
            try {
                $pengguna = $notifikasi->pengguna;
                if ($pengguna && $pengguna->email) {
                    \Illuminate\Support\Facades\Mail::to($pengguna->email)
                        ->send(new \App\Mail\NotificationMail($notifikasi));
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim pemberitahuan email: ' . $e->getMessage());
            }
        });
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}

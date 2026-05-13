<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RumpunIlmu extends Model
{
    use HasFactory;

    protected $table = 'mst_rumpun_ilmu';
    protected $primaryKey = 'id_rumpun';

    protected $fillable = [
        'kode_rumpun',
        'nama_rumpun',
        'id_rumpun_induk'
    ];

    public function subRumpun()
    {
        return $this->hasMany(RumpunIlmu::class, 'id_rumpun_induk', 'id_rumpun');
    }

    public function indukRumpun()
    {
        return $this->belongsTo(RumpunIlmu::class, 'id_rumpun_induk', 'id_rumpun');
    }
}

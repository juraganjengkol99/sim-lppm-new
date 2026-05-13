<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FiturUnggulan extends Model
{
    use HasFactory;

    protected $table = 'mst_fitur_unggulan';

    protected $fillable = [
        'icon',
        'title',
        'description',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

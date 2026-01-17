<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatGambar extends Model
{
    protected $table = 'tempat_gambar';

    protected $fillable = [
        'tempat_id',
        'jenis',
        'path'
    ];

    public $timestamps = false;
}

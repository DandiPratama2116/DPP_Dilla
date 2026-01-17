<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tempat extends Model
{
    protected $table = 'tempat';

    protected $fillable = [
        'nama',
        'alamat',
        'deskripsi',
        'jam_buka',
        'jam_tutup',
        'kategori_id',
        'fasilitas',
        'header_image',
        'status'
    ];
}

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
        'status',
        'latitude',
        'longitude'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function galleries()
    {
        return $this->hasMany(TempatGambar::class, 'tempat_id');
    }
}

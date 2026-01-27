<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    
    protected $fillable = ['nama'];

    public function tempat()
    {
        return $this->hasMany(Tempat::class, 'kategori_id');
    }
}

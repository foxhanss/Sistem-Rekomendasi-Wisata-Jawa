<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $guarded = [];
    
    // Accessor untuk mendapatkan URL gambar
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }
        return asset('images/placeholder.jpg');
    }
    
    public function destinasiWisata()
    {
        return $this->hasMany(DestinasiWisata::class, 'kategori_id');
    }
}

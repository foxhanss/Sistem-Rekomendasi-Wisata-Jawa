<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinasiWisata extends Model
{
    protected $table = 'destinasi_wisata';
    protected $guarded = [];

    // Accessor untuk mendapatkan URL gambar
    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }
        return asset('images/placeholder.jpg'); // Placeholder jika tidak ada gambar
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }


    public function aturan()
    {
        return $this->hasMany(Aturan::class, 'destinasi_id');
    }

    public function konsultasi()
    {
        return $this->hasMany(Konsultasi::class, 'destinasi_id');
    }
}

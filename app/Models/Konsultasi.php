<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasi'; // ← TAMBAHKAN INI
    protected $guarded = [];
    
    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
    
    public function destinasi()
    {
        return $this->belongsTo(DestinasiWisata::class, 'destinasi_id');
    }
    
    public function gejala()
    {
        return $this->belongsToMany(Gejala::class, 'konsultasi_gejala', 'konsultasi_id', 'gejala_id');
    }
}

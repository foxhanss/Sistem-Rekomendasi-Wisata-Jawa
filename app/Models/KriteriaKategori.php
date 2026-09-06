<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KriteriaKategori extends Model
{
    protected $table = 'kriteria_kategori';

    public function gejala(): HasMany
    {
        return $this->hasMany(Gejala::class, 'kriteria_kategori_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    protected $table = 'gejala';

    protected $fillable = [
        'kode',
        'nama',
        'pertanyaan',
        'kriteria_kategori_id',
        'urutan',
    ];

    // Konstanta pivot biar konsisten (samakan dengan Aturan) [file:3568]
    public const PIVOT_TABLE = 'aturan_gejala';
    public const PIVOT_FK_THIS = 'gejala_id';
    public const PIVOT_FK_RELATED = 'aturan_id';

    public function kriteriaKategori(): BelongsTo
    {
        return $this->belongsTo(KriteriaKategori::class, 'kriteria_kategori_id', 'id');
    }

    public function aturan(): BelongsToMany
    {
        return $this->belongsToMany(
            Aturan::class,
            self::PIVOT_TABLE,
            self::PIVOT_FK_THIS,
            self::PIVOT_FK_RELATED
        )
            ->withTimestamps(); // pivot punya created_at & updated_at [file:3568]
    }
}

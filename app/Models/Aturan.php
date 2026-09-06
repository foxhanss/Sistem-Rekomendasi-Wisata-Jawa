<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aturan extends Model
{
    protected $table = 'aturan';

    protected $fillable = [
        'destinasi_id',
        'operator',
        'faktor_kepastian',
    ];

    // Konstanta pivot biar konsisten
    public const PIVOT_TABLE = 'aturan_gejala';
    public const PIVOT_FK_THIS = 'aturan_id';
    public const PIVOT_FK_RELATED = 'gejala_id';

    public function destinasi(): BelongsTo
    {
        return $this->belongsTo(DestinasiWisata::class, 'destinasi_id');
    }

    public function gejala(): BelongsToMany
    {
        return $this->belongsToMany(
            Gejala::class,
            self::PIVOT_TABLE,
            self::PIVOT_FK_THIS,
            self::PIVOT_FK_RELATED
        )
            ->withTimestamps(); // pivot punya created_at & updated_at [file:3568]
    }

    public function grup(): HasMany
    {
        return $this->hasMany(AturanGrup::class, 'aturan_id');
    }
}

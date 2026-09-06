<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AturanGrup extends Model
{
    protected $table = 'aturan_grup';

    protected $fillable = [
        'aturan_id',
        'kategori_id',
        'operator',
    ];

    public function aturan(): BelongsTo
    {
        return $this->belongsTo(Aturan::class, 'aturan_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KriteriaKategori::class, 'kategori_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(AturanGrupItem::class, 'aturan_grup_id');
    }
}

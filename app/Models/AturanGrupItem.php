<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AturanGrupItem extends Model
{
    protected $table = 'aturan_grup_item';

    protected $fillable = [
        'aturan_grup_id',
        'gejala_id',
    ];

    public function grup(): BelongsTo
    {
        return $this->belongsTo(AturanGrup::class, 'aturan_grup_id');
    }

    public function gejala(): BelongsTo
    {   
        return $this->belongsTo(Gejala::class, 'gejala_id');
    }
}

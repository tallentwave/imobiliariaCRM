<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionItem extends Model
{
    protected $guarded = [];

    public const CONDITIONS = [
        'NOVO' => 'Novo',
        'BOM' => 'Bom',
        'REGULAR' => 'Regular',
        'RUIM' => 'Ruim',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function conditionLabel(): string
    {
        return self::CONDITIONS[$this->condition] ?? $this->condition;
    }
}

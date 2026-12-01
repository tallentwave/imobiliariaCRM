<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantScreening extends Model
{
    protected $guarded = [];

    protected $casts = [
        'references' => 'array',
        'decided_at' => 'datetime',
    ];

    public const STATUSES = [
        'PENDING' => 'Pendente',
        'DONE' => 'Concluída',
    ];

    public const OWNER_DECISIONS = [
        'APPROVED' => 'Aprovado',
        'REJECTED' => 'Recusado',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function ownerDecisionLabel(): ?string
    {
        return $this->owner_decision ? (self::OWNER_DECISIONS[$this->owner_decision] ?? $this->owner_decision) : null;
    }
}

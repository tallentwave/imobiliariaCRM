<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PropertyDossier extends Model
{
    protected $guarded = [];

    protected $casts = [
        'approved_at' => 'datetime',
        'valid_until' => 'date',
    ];

    public const STATUSES = [
        'PENDING' => 'Pendente',
        'IN_REVIEW' => 'Em análise',
        'APPROVED' => 'Aprovado',
        'REJECTED' => 'Rejeitado',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(DossierItem::class, 'dossier_id');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isApprovedAndValid(): bool
    {
        return $this->status === 'APPROVED'
            && (! $this->valid_until || $this->valid_until->isFuture());
    }
}

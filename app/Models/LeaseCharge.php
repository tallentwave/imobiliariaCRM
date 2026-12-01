<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaseCharge extends Model
{
    protected $guarded = [];

    protected $casts = [
        'reference_month' => 'date',
        'due_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public const STATUSES = [
        'OPEN' => 'Em aberto',
        'PAID' => 'Paga',
        'LATE' => 'Atrasada',
        'CANCELLED' => 'Cancelada',
    ];

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(OwnerPayout::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isLate(): bool
    {
        return $this->status === 'OPEN' && $this->due_date->isPast();
    }
}

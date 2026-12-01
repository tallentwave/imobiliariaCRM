<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lease extends Model
{
    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'next_adjustment_at' => 'date',
        'guarantee_expires_at' => 'date',
        'adjustment_alerted_at' => 'datetime',
        'guarantee_alerted_at' => 'datetime',
        'end_alerted_at' => 'datetime',
    ];

    public const STATUSES = [
        'ACTIVE' => 'Ativo',
        'ENDED' => 'Encerrado',
        'TERMINATED' => 'Rescindido',
    ];

    public const ADJUSTMENT_INDEXES = [
        'IGPM' => 'IGP-M',
        'IPCA' => 'IPCA',
    ];

    public const GUARANTEE_TYPES = [
        'SEGURO_FIANCA' => 'Seguro fiança',
        'CAPITALIZACAO' => 'Capitalização',
        'CAUCAO' => 'Caução',
        'FIADOR' => 'Fiador',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    public function tenantContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'tenant_contact_id');
    }

    public function charges(): HasMany
    {
        return $this->hasMany(LeaseCharge::class)->orderByDesc('reference_month');
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class);
    }

    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(MaintenanceRequest::class)->latest();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function adjustmentIndexLabel(): string
    {
        return self::ADJUSTMENT_INDEXES[$this->adjustment_index] ?? $this->adjustment_index;
    }

    public function guaranteeTypeLabel(): ?string
    {
        return $this->guarantee_type ? (self::GUARANTEE_TYPES[$this->guarantee_type] ?? $this->guarantee_type) : null;
    }
}

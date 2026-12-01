<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRequest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'sla_due_at' => 'datetime',
        'resolved_at' => 'datetime',
        'owner_approved_at' => 'datetime',
    ];

    public const PRIORITIES = [
        'BAIXA' => 'Baixa',
        'MEDIA' => 'Média',
        'ALTA' => 'Alta',
        'URGENTE' => 'Urgente',
    ];

    public const STATUSES = [
        'OPEN' => 'Aberto',
        'IN_PROGRESS' => 'Em andamento',
        'DONE' => 'Concluído',
    ];

    public const PAYERS = [
        'TENANT' => 'Inquilino',
        'OWNER' => 'Proprietário',
    ];

    protected static function booted(): void
    {
        static::creating(function (MaintenanceRequest $request) {
            if (! $request->sla_due_at) {
                $request->sla_due_at = now()->addDays(match ($request->priority) {
                    'URGENTE' => 1,
                    'ALTA' => 2,
                    'MEDIA' => 5,
                    default => 10,
                });
            }
        });
    }

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function openedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opened_by');
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function payerLabel(): ?string
    {
        return $this->payer ? (self::PAYERS[$this->payer] ?? $this->payer) : null;
    }

    public function isSlaOverdue(): bool
    {
        return $this->status !== 'DONE' && $this->sla_due_at && $this->sla_due_at->isPast();
    }
}

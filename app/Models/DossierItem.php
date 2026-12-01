<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class DossierItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'issued_at' => 'date',
        'expires_at' => 'date',
    ];

    public const TYPES = [
        'MATRICULA' => 'Matrícula atualizada',
        'CERTIDAO_ONUS' => 'Certidão de ônus reais',
        'CERTIDOES_PROPRIETARIO' => 'Certidões do proprietário',
        'IPTU' => 'IPTU (quitação ou guia)',
        'CONDOMINIO' => 'Declaração de quitação de condomínio',
        'AVERBACAO' => 'Averbação de construção',
        'IDENTIDADE_PROPRIETARIO' => 'Identidade do proprietário',
    ];

    public const STATUSES = [
        'PENDING' => 'Pendente',
        'OK' => 'OK',
        'ISSUE' => 'Pendência',
        'NA' => 'Não se aplica',
    ];

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(PropertyDossier::class, 'dossier_id');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}

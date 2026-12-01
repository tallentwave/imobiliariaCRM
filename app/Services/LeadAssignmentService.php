<?php

namespace App\Services;

use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Carbon;

class LeadAssignmentService
{
    /**
     * Decide quem deve receber um novo lead.
     *
     * Ordem de prioridade:
     * 1. Captador do imóvel (contrato de captação ativo) — tem 30 minutos para
     *    iniciar o atendimento antes de o lead ser redistribuído (ProcessLeadSla).
     * 2. Corretor responsável pelo imóvel de origem (se houver e estiver ativo).
     * 3. Corretor ativo com menos leads recebidos nas últimas 24h (balanceamento de carga).
     * 4. Round-robin simples entre corretores ativos, se houver empate.
     */
    public function pickAgent(?Property $property = null): ?User
    {
        $captorUserId = $property?->activeListingAgreement()?->captor_user_id;

        if ($captorUserId) {
            $captor = User::where('id', $captorUserId)->where('active', true)->first();

            if ($captor) {
                return $captor;
            }
        }

        if ($property?->agent_id) {
            $propertyAgent = User::role('corretor')->where('id', $property->agent_id)->where('active', true)->first();

            if ($propertyAgent) {
                return $propertyAgent;
            }
        }

        return $this->leastLoadedAgent();
    }

    public function leastLoadedAgent(?int $excludeUserId = null): ?User
    {
        $since = Carbon::now()->subDay();

        return User::role('corretor')
            ->where('active', true)
            ->when($excludeUserId, fn ($q, $id) => $q->where('id', '!=', $id))
            ->withCount(['leads as recent_leads_count' => fn ($q) => $q->where('created_at', '>=', $since)])
            ->orderBy('recent_leads_count')
            ->orderBy('id')
            ->first();
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Lease;
use App\Services\LeaseService;
use Illuminate\Console\Command;

class GenerateLeaseCharges extends Command
{
    protected $signature = 'locacao:gerar-cobrancas';

    protected $description = 'Garante que todo contrato de locação ativo tenha uma cobrança gerada para o mês atual';

    public function handle(LeaseService $leaseService): int
    {
        $leases = Lease::where('status', 'ACTIVE')->get();
        $generated = 0;

        foreach ($leases as $lease) {
            if ($leaseService->generateChargeForMonth($lease, now())) {
                $generated++;
            }
        }

        $this->info("Cobranças geradas: {$generated} (de ".$leases->count().' contrato(s) ativo(s)).');

        return self::SUCCESS;
    }
}

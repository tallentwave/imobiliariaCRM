<?php

namespace App\Console\Commands;

use App\Models\Contact;
use App\Models\DossierItem;
use App\Models\Lease;
use App\Models\LeaseCharge;
use App\Models\MaintenanceRequest;
use App\Models\User;
use App\Notifications\DossierExpiryAlert;
use App\Notifications\LeaseAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessLeaseAlerts extends Command
{
    protected $signature = 'locacao:alertas';

    protected $description = 'Processa alertas de locação: reajuste, garantia vencendo, fim de contrato, cobrança em atraso e certidão do dossiê vencendo';

    public function handle(): int
    {
        $count = 0;
        $count += $this->checkAdjustments();
        $count += $this->checkGuarantees();
        $count += $this->checkEndings();
        $count += $this->checkOverdueCharges();
        $count += $this->checkDossierExpirations();
        $count += $this->checkOverdueMaintenance();

        $this->info("Alertas de locação processados: {$count}.");

        return self::SUCCESS;
    }

    private function checkAdjustments(): int
    {
        $leases = Lease::where('status', 'ACTIVE')
            ->whereNull('adjustment_alerted_at')
            ->whereNotNull('next_adjustment_at')
            ->whereDate('next_adjustment_at', '<=', now()->addDays(30))
            ->get();

        foreach ($leases as $lease) {
            $this->notifyTeamAndParties($lease, 'adjustment');
            $lease->update(['adjustment_alerted_at' => now()]);
        }

        return $leases->count();
    }

    private function checkGuarantees(): int
    {
        $leases = Lease::where('status', 'ACTIVE')
            ->whereNull('guarantee_alerted_at')
            ->whereNotNull('guarantee_expires_at')
            ->whereDate('guarantee_expires_at', '<=', now()->addDays(45))
            ->get();

        foreach ($leases as $lease) {
            $this->notifyTeam($lease, 'guarantee');
            $lease->update(['guarantee_alerted_at' => now()]);
        }

        return $leases->count();
    }

    private function checkEndings(): int
    {
        $leases = Lease::where('status', 'ACTIVE')
            ->whereNull('end_alerted_at')
            ->whereDate('ends_at', '<=', now()->addDays(90))
            ->get();

        foreach ($leases as $lease) {
            $this->notifyTeam($lease, 'ending');
            $this->notifyOwners($lease, 'ending');
            $lease->update(['end_alerted_at' => now()]);
        }

        return $leases->count();
    }

    private function checkOverdueCharges(): int
    {
        $charges = LeaseCharge::where('status', 'OPEN')
            ->whereDate('due_date', '<=', now()->subDay())
            ->with('lease')
            ->get();

        foreach ($charges as $charge) {
            $charge->update(['status' => 'LATE']);

            $label = $charge->reference_month->translatedFormat('m/Y');
            $this->notifyTeam($charge->lease, 'overdue', $label);
            $this->notifyTenant($charge->lease, 'overdue', $label);
        }

        return $charges->count();
    }

    private function checkDossierExpirations(): int
    {
        $items = DossierItem::whereNull('expiry_alerted_at')
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', now()->addDays(15))
            ->with('dossier.property')
            ->get();

        foreach ($items as $item) {
            foreach (User::role('admin')->get() as $admin) {
                $this->notifySafely($admin, new DossierExpiryAlert($item));
            }
            $item->update(['expiry_alerted_at' => now()]);
        }

        return $items->count();
    }

    private function checkOverdueMaintenance(): int
    {
        $requests = MaintenanceRequest::whereNull('overdue_alerted_at')
            ->whereNotIn('status', ['DONE'])
            ->whereNotNull('sla_due_at')
            ->whereDate('sla_due_at', '<=', now())
            ->with('lease.property')
            ->get();

        foreach ($requests as $request) {
            $this->notifyTeam($request->lease, 'maintenance_overdue', $request->category);
            $request->update(['overdue_alerted_at' => now()]);
        }

        return $requests->count();
    }

    private function notifyTeamAndParties(Lease $lease, string $type, ?string $extra = null): void
    {
        $this->notifyTeam($lease, $type, $extra);
        $this->notifyOwners($lease, $type, $extra);
        $this->notifyTenant($lease, $type, $extra);
    }

    private function notifyTeam(Lease $lease, string $type, ?string $extra = null): void
    {
        foreach (User::role('admin')->get() as $admin) {
            $this->notifySafely($admin, new LeaseAlert($lease, $type, $extra));
        }
    }

    /**
     * Só chega ao proprietário/inquilino de fato quando o Contato já tiver uma
     * conta de login vinculada (contacts.user_id) — ou seja, a partir da Etapa 3
     * (portais), quando o convite for enviado. Até lá, isso é um no-op silencioso.
     */
    private function notifyOwners(Lease $lease, string $type, ?string $extra = null): void
    {
        foreach ($lease->property->owners as $owner) {
            $this->notifyContactUser($owner, new LeaseAlert($lease, $type, $extra));
        }
    }

    private function notifyTenant(Lease $lease, string $type, ?string $extra = null): void
    {
        $this->notifyContactUser($lease->tenantContact, new LeaseAlert($lease, $type, $extra));
    }

    private function notifyContactUser(?Contact $contact, $notification): void
    {
        if ($contact?->user) {
            $this->notifySafely($contact->user, $notification);
        }
    }

    private function notifySafely(User $user, $notification): void
    {
        try {
            $user->notify($notification);
        } catch (\Throwable $e) {
            Log::warning('Falha ao enviar alerta de locação para o usuário #'.$user->id.': '.$e->getMessage());
        }
    }
}

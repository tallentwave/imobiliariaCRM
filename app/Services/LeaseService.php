<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\Lease;
use App\Models\LeaseCharge;
use App\Models\OwnerPayout;
use Illuminate\Support\Carbon;

class LeaseService
{
    public function createFromDeal(Deal $deal): Lease
    {
        $startsAt = $deal->closed_at ? Carbon::parse($deal->closed_at) : now();
        $endsAt = $startsAt->copy()->addMonths(12);

        $lease = Lease::create([
            'organization_id' => $deal->organization_id,
            'property_id' => $deal->property_id,
            'deal_id' => $deal->id,
            'tenant_contact_id' => $deal->buyer_contact_id,
            'starts_at' => $startsAt->toDateString(),
            'ends_at' => $endsAt->toDateString(),
            'rent_amount' => $deal->value,
            'due_day' => min((int) $startsAt->day, 28),
            'adjustment_index' => 'IGPM',
            'next_adjustment_at' => $endsAt->toDateString(),
            'admin_fee_percent' => 10,
            'status' => 'ACTIVE',
        ]);

        $this->generateChargeForMonth($lease, $startsAt);

        return $lease;
    }

    /**
     * Garante que exista uma cobrança para o mês informado (idempotente —
     * não duplica se já existir uma para o mesmo lease + mês de referência).
     */
    public function generateChargeForMonth(Lease $lease, Carbon $month): ?LeaseCharge
    {
        $referenceMonth = $month->copy()->startOfMonth();

        $existing = LeaseCharge::where('lease_id', $lease->id)
            ->whereDate('reference_month', $referenceMonth->toDateString())
            ->first();

        if ($existing) {
            return null;
        }

        $dueDay = min($lease->due_day, $referenceMonth->daysInMonth);
        $rent = (float) $lease->rent_amount;

        $charge = LeaseCharge::create([
            'lease_id' => $lease->id,
            'reference_month' => $referenceMonth->toDateString(),
            'due_date' => $referenceMonth->copy()->day($dueDay)->toDateString(),
            'rent' => $rent,
            'condo_fee' => 0,
            'iptu' => 0,
            'other' => 0,
            'total' => $rent,
            'status' => 'OPEN',
        ]);

        $this->generatePayoutsForCharge($charge, $lease);

        return $charge;
    }

    /**
     * Rateia o valor do aluguel (menos a taxa de administração) entre os
     * proprietários do imóvel, conforme o percentual de titularidade de cada um.
     */
    public function generatePayoutsForCharge(LeaseCharge $charge, ?Lease $lease = null): void
    {
        $lease ??= $charge->lease;
        $owners = $lease->property->owners()->wherePivot('authorization_status', 'AUTHORIZED')->get();

        if ($owners->isEmpty()) {
            $owners = $lease->property->owners()->get();
        }

        if ($owners->isEmpty()) {
            return;
        }

        $totalPercentage = (float) $owners->sum('pivot.ownership_percentage');
        $rent = (float) $charge->rent;
        $adminFeePercent = (float) $lease->admin_fee_percent;

        foreach ($owners as $owner) {
            $share = $totalPercentage > 0
                ? ((float) $owner->pivot->ownership_percentage) / $totalPercentage
                : 1 / $owners->count();

            $gross = round($rent * $share, 2);
            $adminFee = round($gross * $adminFeePercent / 100, 2);

            OwnerPayout::updateOrCreate(
                ['lease_charge_id' => $charge->id, 'owner_contact_id' => $owner->id],
                ['gross' => $gross, 'admin_fee' => $adminFee, 'net' => $gross - $adminFee]
            );
        }
    }
}

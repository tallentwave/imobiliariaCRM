<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\LeaseCharge;
use App\Models\OwnerPayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaseController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAccess();

        $leases = Lease::query()
            ->where('organization_id', Auth::user()->organization_id)
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->with(['property', 'tenantContact'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.leases.index', compact('leases'));
    }

    public function show(Lease $lease)
    {
        $this->authorizeAccess();

        $lease->load(['property.owners', 'tenantContact', 'charges.payouts.ownerContact', 'inspections.items', 'maintenanceRequests']);

        return view('admin.leases.show', compact('lease'));
    }

    public function markChargePaid(LeaseCharge $charge)
    {
        $this->authorizeAccess(manage: true);

        $charge->update([
            'status' => 'PAID',
            'paid_amount' => $charge->total,
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Cobrança marcada como paga.');
    }

    public function markPayoutPaid(OwnerPayout $payout)
    {
        $this->authorizeAccess(manage: true);

        abort_unless($payout->leaseCharge->status === 'PAID', 422, 'O repasse só pode ser marcado como pago depois que a cobrança do inquilino for recebida.');

        $payout->update(['paid_at' => now()]);

        return back()->with('success', 'Repasse marcado como pago.');
    }

    private function authorizeAccess(bool $manage = false): void
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return;
        }

        abort_unless($user->can($manage ? 'finance.manage' : 'finance.view'), 403);
    }
}

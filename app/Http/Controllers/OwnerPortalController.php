<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Inspection;
use App\Models\MaintenanceRequest;
use App\Models\OwnerPayout;
use App\Models\TenantScreening;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class OwnerPortalController extends Controller
{
    public function index(Request $request)
    {
        $contact = $this->contact();
        $properties = $contact ? $contact->ownedProperties()->with('dossier')->get() : collect();
        $propertyIds = $properties->pluck('id');

        $payouts = $propertyIds->isEmpty() ? collect() : OwnerPayout::where('owner_contact_id', $contact->id)
            ->with('leaseCharge.lease.property')
            ->latest()
            ->take(12)
            ->get();

        $inspections = $propertyIds->isEmpty() ? collect() : Inspection::whereIn('property_id', $propertyIds)
            ->with('property')
            ->whereNotNull('performed_at')
            ->whereNull('owner_accepted_at')
            ->get();

        $screenings = $propertyIds->isEmpty() ? collect() : TenantScreening::whereIn('property_id', $propertyIds)
            ->where('status', 'DONE')
            ->whereNull('owner_decision')
            ->with(['contact', 'property'])
            ->get();

        $maintenance = $propertyIds->isEmpty() ? collect() : MaintenanceRequest::whereHas('lease', fn ($q) => $q->whereIn('property_id', $propertyIds))
            ->with('lease.property')
            ->latest()
            ->take(10)
            ->get();

        return view('owner.index', compact('contact', 'properties', 'payouts', 'inspections', 'screenings', 'maintenance'));
    }

    public function acceptInspection(Inspection $inspection)
    {
        $this->authorizeProperty($inspection->property_id);

        $inspection->update(['owner_accepted_at' => now()]);

        return back()->with('success', 'Laudo de vistoria aceito.');
    }

    public function decideScreening(Request $request, TenantScreening $screening)
    {
        $this->authorizeProperty($screening->property_id);

        $data = $request->validate([
            'decision' => ['required', 'in:APPROVED,REJECTED'],
        ]);

        $screening->update(['owner_decision' => $data['decision'], 'decided_at' => now()]);

        return back()->with('success', 'Decisão registrada.');
    }

    public function approveMaintenance(MaintenanceRequest $maintenanceRequest)
    {
        $propertyId = $maintenanceRequest->lease->property_id;
        $this->authorizeProperty($propertyId);

        $maintenanceRequest->update(['owner_approved_at' => now()]);

        return back()->with('success', 'Orçamento aprovado.');
    }

    public function statement(string $month)
    {
        $contact = $this->contact();
        abort_unless($contact, 404);

        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $payouts = OwnerPayout::where('owner_contact_id', $contact->id)
            ->whereHas('leaseCharge', fn ($q) => $q->whereDate('reference_month', $start->toDateString()))
            ->with('leaseCharge.lease.property')
            ->get();

        $pdf = Pdf::loadView('owner.statement', compact('contact', 'payouts', 'start'));

        return $pdf->download("extrato-{$month}.pdf");
    }

    public function annualReport(int $year)
    {
        $contact = $this->contact();
        abort_unless($contact, 404);

        $payouts = OwnerPayout::where('owner_contact_id', $contact->id)
            ->whereHas('leaseCharge', fn ($q) => $q->whereYear('reference_month', $year))
            ->with('leaseCharge.lease.property')
            ->get();

        $pdf = Pdf::loadView('owner.annual-report', compact('contact', 'payouts', 'year'));

        return $pdf->download("informe-anual-{$year}.pdf");
    }

    private function contact(): ?Contact
    {
        return Contact::where('user_id', Auth::id())->first();
    }

    private function authorizeProperty(int $propertyId): void
    {
        $contact = $this->contact();

        abort_unless($contact && $contact->ownedProperties()->where('properties.id', $propertyId)->exists(), 403);
    }
}

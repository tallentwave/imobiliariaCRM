<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Inspection;
use App\Models\Lease;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantPortalController extends Controller
{
    public function index()
    {
        $contact = $this->contact();
        $lease = $contact ? Lease::where('tenant_contact_id', $contact->id)->where('status', 'ACTIVE')->with('property')->latest()->first() : null;

        $charges = $lease ? $lease->charges()->take(12)->get() : collect();
        $inspections = $lease ? $lease->inspections()->whereNotNull('performed_at')->get() : collect();
        $maintenance = $lease ? $lease->maintenanceRequests()->get() : collect();

        return view('tenant.index', compact('contact', 'lease', 'charges', 'inspections', 'maintenance'));
    }

    public function contractPdf(Lease $lease)
    {
        $this->authorizeLease($lease);

        $lease->load('property', 'tenantContact');
        $pdf = Pdf::loadView('tenant.contract', compact('lease'));

        return $pdf->download("contrato-locacao-{$lease->id}.pdf");
    }

    public function acceptInspection(Inspection $inspection)
    {
        $this->authorizeLease($inspection->lease);

        $inspection->update(['tenant_accepted_at' => now()]);

        return back()->with('success', 'Laudo de vistoria aceito.');
    }

    public function storeMaintenance(Request $request)
    {
        $contact = $this->contact();
        $lease = $contact ? Lease::where('tenant_contact_id', $contact->id)->where('status', 'ACTIVE')->first() : null;

        abort_unless($lease, 404);

        $data = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'priority' => ['required', 'in:BAIXA,MEDIA,ALTA,URGENTE'],
        ]);

        $lease->maintenanceRequests()->create($data + ['opened_by' => Auth::id()]);

        return back()->with('success', 'Chamado de manutenção aberto.');
    }

    private function contact(): ?Contact
    {
        return Contact::where('user_id', Auth::id())->first();
    }

    private function authorizeLease(?Lease $lease): void
    {
        $contact = $this->contact();

        abort_unless($lease && $contact && $lease->tenant_contact_id === $contact->id, 403);
    }
}

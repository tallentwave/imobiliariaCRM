<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceRequestController extends Controller
{
    public function store(Request $request, Lease $lease)
    {
        $this->authorizeAccess();

        $data = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'priority' => ['required', 'in:BAIXA,MEDIA,ALTA,URGENTE'],
        ]);

        $lease->maintenanceRequests()->create($data + ['opened_by' => Auth::id()]);

        return back()->with('success', 'Chamado de manutenção aberto.');
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $this->authorizeAccess();

        $data = $request->validate([
            'status' => ['required', 'in:OPEN,IN_PROGRESS,DONE'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'payer' => ['nullable', 'in:TENANT,OWNER'],
        ]);

        if ($data['status'] === 'DONE' && ! $maintenanceRequest->resolved_at) {
            $data['resolved_at'] = now();
        }

        $maintenanceRequest->update($data);

        return back()->with('success', 'Chamado atualizado.');
    }

    private function authorizeAccess(): void
    {
        $user = Auth::user();

        abort_unless($user->hasRole('admin') || $user->can('properties.manage'), 403);
    }
}

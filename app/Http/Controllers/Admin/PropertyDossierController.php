<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DossierItem;
use App\Models\Property;
use App\Models\PropertyDossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyDossierController extends Controller
{
    public function show(Property $property)
    {
        $this->authorize('view', $property);

        $dossier = $property->dossier ?? $property->dossier()->create(['status' => 'PENDING']);

        if ($dossier->items()->count() === 0) {
            foreach (array_keys(DossierItem::TYPES) as $type) {
                $dossier->items()->create(['type' => $type, 'status' => 'PENDING']);
            }
        }

        $dossier->load(['items.documents', 'reviewedBy']);

        return view('admin.properties.dossier', compact('property', 'dossier'));
    }

    public function updateItem(Request $request, DossierItem $item)
    {
        $this->authorize('manageItems', $item->dossier);

        $data = $request->validate([
            'status' => ['required', 'in:PENDING,OK,ISSUE,NA'],
            'issued_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $item->update($data);

        return back()->with('success', 'Item do dossiê atualizado.');
    }

    public function storeDocument(Request $request, DossierItem $item)
    {
        $this->authorize('manageItems', $item->dossier);

        $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png'],
        ]);

        $file = $request->file('file');
        $path = $file->store("documents/dossiers/{$item->dossier_id}/{$item->id}", 'local');

        $item->documents()->create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'uploaded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Documento enviado.');
    }

    public function approve(Property $property)
    {
        $dossier = $property->dossier;
        $this->authorize('decide', $dossier);

        abort_if(
            $dossier->items()->whereIn('status', ['PENDING', 'ISSUE'])->exists(),
            422,
            'Todos os itens do dossiê precisam estar OK ou Não se aplica antes de aprovar.'
        );

        $validUntil = $dossier->items()->whereNotNull('expires_at')->min('expires_at');

        $dossier->update([
            'status' => 'APPROVED',
            'reviewed_by' => Auth::id(),
            'approved_at' => now(),
            'valid_until' => $validUntil,
            'notes' => null,
        ]);

        $property->update(['verified_until' => $validUntil]);

        return back()->with('success', 'Dossiê aprovado — imóvel verificado'.($validUntil ? ' até '.\Carbon\Carbon::parse($validUntil)->format('d/m/Y').'.' : ', sem data de validade definida.'));
    }

    public function reject(Request $request, Property $property)
    {
        $dossier = $property->dossier;
        $this->authorize('decide', $dossier);

        $data = $request->validate([
            'notes' => ['required', 'string', 'max:500'],
        ]);

        $dossier->update([
            'status' => 'REJECTED',
            'reviewed_by' => Auth::id(),
            'approved_at' => null,
            'valid_until' => null,
            'notes' => $data['notes'],
        ]);

        $property->update(['verified_until' => null]);

        return back()->with('success', 'Dossiê rejeitado. O imóvel deixa de ficar verificado.');
    }
}

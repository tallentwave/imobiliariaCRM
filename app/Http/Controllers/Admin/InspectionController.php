<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inspection;
use App\Models\InspectionItem;
use App\Models\Lease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InspectionController extends Controller
{
    public function store(Request $request, Lease $lease)
    {
        $this->authorizeAccess();

        $data = $request->validate([
            'type' => ['required', 'in:ENTRY,EXIT,PERIODIC'],
        ]);

        Inspection::create([
            'property_id' => $lease->property_id,
            'lease_id' => $lease->id,
            'type' => $data['type'],
        ]);

        return back()->with('success', 'Vistoria criada.');
    }

    public function perform(Request $request, Inspection $inspection)
    {
        $this->authorizeAccess();

        $inspection->update([
            'performed_at' => now(),
            'inspector_user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Vistoria marcada como realizada.');
    }

    public function storeItem(Request $request, Inspection $inspection)
    {
        $this->authorizeAccess();

        $data = $request->validate([
            'room' => ['required', 'string', 'max:255'],
            'item' => ['required', 'string', 'max:255'],
            'condition' => ['required', 'in:NOVO,BOM,REGULAR,RUIM'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $inspection->items()->create($data);

        return back()->with('success', 'Item do laudo adicionado.');
    }

    public function destroyItem(InspectionItem $item)
    {
        $this->authorizeAccess();

        $item->delete();

        return back()->with('success', 'Item removido.');
    }

    private function authorizeAccess(): void
    {
        $user = Auth::user();

        abort_unless($user->hasRole('admin') || $user->can('properties.manage'), 403);
    }
}

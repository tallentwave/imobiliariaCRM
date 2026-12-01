<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\TenantScreening;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantScreeningController extends Controller
{
    public function store(Request $request, Deal $deal)
    {
        $this->authorizeAccess();

        abort_unless($deal->property->purpose === 'aluguel', 422, 'Análise de inquilino só se aplica a negócios de aluguel.');

        $data = $request->validate([
            'declared_income' => ['nullable', 'numeric', 'min:0'],
            'credit_result' => ['nullable', 'string', 'max:255'],
            'lawsuits_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        TenantScreening::updateOrCreate(
            ['contact_id' => $deal->buyer_contact_id, 'property_id' => $deal->property_id],
            $data + ['status' => 'DONE']
        );

        return back()->with('success', 'Análise do inquilino registrada — aguardando decisão do proprietário.');
    }

    private function authorizeAccess(): void
    {
        $user = Auth::user();

        abort_unless($user->hasRole('admin') || $user->can('properties.manage'), 403);
    }
}

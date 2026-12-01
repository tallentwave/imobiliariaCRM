<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PortalInviteController extends Controller
{
    public function store(Request $request, Contact $contact)
    {
        abort_unless(Auth::user()->hasRole('admin'), 403);

        $data = $request->validate([
            'role' => ['required', 'in:proprietario,inquilino'],
        ]);

        abort_unless($contact->email, 422, 'O contato precisa ter um e-mail cadastrado para receber o convite.');

        $user = $contact->user;

        if (! $user) {
            $user = User::create([
                'name' => $contact->displayName(),
                'email' => $contact->email,
                'password' => Hash::make(Str::random(40)),
                'organization_id' => $contact->organization_id,
                'unit_id' => $contact->unit_id,
                'active' => true,
                'email_verified_at' => now(),
            ]);

            $contact->update(['user_id' => $user->id]);
        }

        $user->syncRoles([$data['role']]);

        try {
            Password::sendResetLink(['email' => $user->email]);
        } catch (\Throwable $e) {
            Log::warning('Falha ao enviar e-mail de convite de portal para '.$user->email.': '.$e->getMessage());

            return back()->with('success', "Acesso criado para {$user->email}, mas o e-mail de convite não pôde ser enviado agora (verifique a configuração de SMTP). Use \"Esqueci minha senha\" na tela de login para gerar o link manualmente.");
        }

        return back()->with('success', "Convite enviado para {$user->email} — a pessoa vai receber um e-mail para criar a senha de acesso ao portal.");
    }
}

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Meu perfil · {{ config('app.name', 'PRISMA') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-brand-100 via-slate-50 to-brand-50 bg-fixed min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="text-xs font-semibold text-brand-600 uppercase tracking-wide">Minha conta</p>
                <h1 class="text-2xl font-bold text-slate-900">Meu perfil</h1>
            </div>
            <a href="{{ url()->previous() === url()->current() ? route('dashboard') : url()->previous() }}" class="text-sm font-semibold text-slate-500 hover:text-brand-700">
                ← Voltar
            </a>
        </div>

        <div class="space-y-6">
            <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <header class="mb-6">
                    <h2 class="text-lg font-semibold text-slate-900">Dados pessoais</h2>
                    <p class="mt-1 text-sm text-slate-500">Atualize seu nome e endereço de e-mail.</p>
                </header>

                <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                    @csrf
                </form>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('patch')

                    <div>
                        <label for="name" class="text-xs font-semibold text-slate-500">Nome</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                            class="mt-1 w-full rounded-lg border-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="text-xs font-semibold text-slate-500">E-mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                            class="mt-1 w-full rounded-lg border-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2">
                                <p class="text-sm text-slate-600">
                                    Seu e-mail ainda não foi verificado.
                                    <button form="send-verification" class="underline font-semibold text-brand-700 hover:text-brand-800">
                                        Clique aqui para reenviar o e-mail de verificação.
                                    </button>
                                </p>

                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-2 font-medium text-sm text-green-600">
                                        Um novo link de verificação foi enviado para o seu e-mail.
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit" class="rounded-lg bg-brand-700 text-white font-semibold px-6 py-2.5 text-sm hover:bg-brand-800">
                            Salvar
                        </button>

                        @if (session('status') === 'profile-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 font-medium">
                                Salvo.
                            </p>
                        @endif
                    </div>
                </form>
            </section>

            <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <header class="mb-6">
                    <h2 class="text-lg font-semibold text-slate-900">Alterar senha</h2>
                    <p class="mt-1 text-sm text-slate-500">Use uma senha longa e única para manter sua conta segura.</p>
                </header>

                <form method="post" action="{{ route('password.update') }}" class="space-y-5">
                    @csrf
                    @method('put')

                    <div>
                        <label for="update_password_current_password" class="text-xs font-semibold text-slate-500">Senha atual</label>
                        <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                            class="mt-1 w-full rounded-lg border-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('current_password', 'updatePassword')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="update_password_password" class="text-xs font-semibold text-slate-500">Nova senha</label>
                        <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                            class="mt-1 w-full rounded-lg border-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('password', 'updatePassword')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="update_password_password_confirmation" class="text-xs font-semibold text-slate-500">Confirmar nova senha</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                            class="mt-1 w-full rounded-lg border-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('password_confirmation', 'updatePassword')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit" class="rounded-lg bg-brand-700 text-white font-semibold px-6 py-2.5 text-sm hover:bg-brand-800">
                            Salvar
                        </button>

                        @if (session('status') === 'password-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 font-medium">
                                Salvo.
                            </p>
                        @endif
                    </div>
                </form>
            </section>

            <section class="bg-white rounded-2xl border border-red-100 shadow-sm p-6 sm:p-8" x-data="{ confirmingDeletion: false }">
                <header class="mb-6">
                    <h2 class="text-lg font-semibold text-red-700">Excluir conta</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Depois de excluída, todos os seus dados serão removidos permanentemente. Baixe qualquer informação que deseje manter antes de continuar.
                    </p>
                </header>

                <button type="button" x-on:click="confirmingDeletion = true"
                    class="rounded-lg bg-red-600 text-white font-semibold px-6 py-2.5 text-sm hover:bg-red-700">
                    Excluir conta
                </button>

                <div x-show="confirmingDeletion" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50">
                    <div x-on:click.outside="confirmingDeletion = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                        <form method="post" action="{{ route('profile.destroy') }}">
                            @csrf
                            @method('delete')

                            <h2 class="text-lg font-semibold text-slate-900">Tem certeza que deseja excluir sua conta?</h2>
                            <p class="mt-2 text-sm text-slate-500">
                                Essa ação é permanente. Digite sua senha para confirmar.
                            </p>

                            <div class="mt-4">
                                <label for="password" class="sr-only">Senha</label>
                                <input id="password" name="password" type="password" placeholder="Senha"
                                    class="w-full rounded-lg border-slate-200 text-sm focus:border-red-500 focus:ring-red-500">
                                @error('password', 'userDeletion')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-6 flex justify-end gap-3">
                                <button type="button" x-on:click="confirmingDeletion = false"
                                    class="rounded-lg bg-slate-100 text-slate-700 font-semibold px-5 py-2.5 text-sm hover:bg-slate-200">
                                    Cancelar
                                </button>
                                <button type="submit" class="rounded-lg bg-red-600 text-white font-semibold px-5 py-2.5 text-sm hover:bg-red-700">
                                    Excluir conta
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
</body>
</html>

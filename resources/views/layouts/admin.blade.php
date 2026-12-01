<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}CRM · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    <link rel="manifest" href="/admin-manifest.webmanifest">
    <meta name="theme-color" content="#0f172a">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="icon" href="/icons/icon-192.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Nova Imóveis CRM">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    @livewireStyles
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-200 transform transition-transform lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="h-16 flex items-center px-6 border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold text-white">
                    {{ \App\Models\Setting::current()->site_name }} <span class="text-accent-500">CRM</span>
                </a>
            </div>
            <nav class="px-3 py-4 space-y-1 text-sm">
                @php $user = auth()->user(); @endphp

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                    <x-admin.nav-icon name="dashboard" /> Dashboard
                </a>

                @if($user->can('contacts.view'))
                    <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.contacts.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="contacts" /> Contatos
                    </a>
                @endif

                @if($user->can('leads.view'))
                    <a href="{{ route('admin.leads.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.leads.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="leads" /> Leads / Funil
                    </a>
                @endif

                @if($user->can('opportunities.view'))
                    <a href="{{ route('admin.opportunities.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.opportunities.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="opportunities" /> Oportunidades
                    </a>
                @endif

                @if($user->can('properties.view'))
                    <a href="{{ route('admin.properties.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.properties.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="properties" /> Imóveis
                    </a>
                @endif

                @if($user->can('listings.view'))
                    <a href="{{ route('admin.listings.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.listings.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="listings" /> Captação
                    </a>
                @endif

                @if($user->can('deals.view'))
                    <a href="{{ route('admin.deals.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.deals.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="deals" /> Negócios
                    </a>
                @endif

                @if($user->can('visits.view'))
                    <a href="{{ route('admin.visits.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.visits.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="visits" /> Visitas
                    </a>
                @endif

                @if($user->hasRole('admin') || $user->hasRole('financeiro'))
                    <a href="{{ route('admin.leases.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.leases.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="leases" /> Locações
                    </a>

                    <a href="{{ route('admin.commissions.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.commissions.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="commissions" /> Comissões
                    </a>
                @endif

                @if($user->hasRole('admin') || $user->hasRole('compliance'))
                    <a href="{{ route('admin.audit.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.audit.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="audit" /> Auditoria
                    </a>
                    <a href="{{ route('admin.privacy.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.privacy.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="privacy" /> Privacidade (LGPD)
                    </a>
                @endif

                @if($user->hasRole('admin'))
                    <a href="{{ route('admin.export.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.export.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="export" /> Exportar p/ portais
                    </a>
                    <a href="{{ route('admin.features.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.features.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="features" /> Características
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="users" /> Usuários
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs('admin.settings.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <x-admin.nav-icon name="settings" /> Configurações
                    </a>
                @endif

                <div class="pt-4 mt-4 border-t border-slate-800">
                    <div
                        x-data="{ show: false }"
                        x-init="
                            window.addEventListener('pwa-install-available', () => show = true);
                            window.addEventListener('pwa-installed', () => show = false);
                            if (window.matchMedia('(display-mode: standalone)').matches) show = false;
                        "
                        x-show="show"
                        x-cloak
                    >
                        <button
                            @click="window.deferredPwaPrompt && window.deferredPwaPrompt.prompt(); show = false"
                            class="w-full flex items-center gap-3 rounded-lg px-3 py-2 bg-accent-500 text-slate-900 font-semibold hover:bg-accent-400"
                        >
                            📲 Instalar app no celular
                        </button>
                    </div>

                    <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-slate-800/60">
                        Ver site público ↗
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-slate-800/60">
                        Meu perfil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-slate-800/60">
                            Sair
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <div class="fixed inset-0 bg-black/40 z-20 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak></div>

        <!-- Content -->
        <div class="flex-1 lg:ml-64">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-10">
                <button class="lg:hidden text-slate-600" @click="sidebarOpen = !sidebarOpen">
                    ☰
                </button>
                <div class="hidden lg:block text-sm text-slate-500">
                    {{ now()->translatedFormat('l, d \d\e F \d\e Y') }}
                </div>
                <div class="flex items-center gap-3">
                    <div class="h-8 w-8 rounded-full bg-brand-700 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="hidden sm:inline text-sm font-medium text-slate-700">{{ auth()->user()->name }}</span>
                    <span class="inline-flex items-center rounded-full bg-brand-50 text-brand-700 text-xs font-semibold px-2.5 py-1">
                        {{ ucfirst(auth()->user()->roles->first()?->name ?? '') }}
                    </span>
                </div>
            </header>

            <main class="p-4 sm:p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
    @livewireScripts
</body>
</html>

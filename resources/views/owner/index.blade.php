<x-owner-layout title="Meus imóveis">
    <h1 class="text-2xl font-bold text-slate-900">Olá, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
    <p class="text-slate-500 text-sm mt-1">Acompanhe seus imóveis, repasses e pendências.</p>

    <h2 class="text-lg font-bold text-slate-900 mt-8 mb-4">Meus imóveis</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @forelse($properties as $property)
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <p class="font-semibold text-slate-800">{{ $property->title }}</p>
                <p class="text-sm text-slate-500">{{ $property->neighborhood }}, {{ $property->city }}</p>
                <div class="mt-2 flex items-center gap-2">
                    <span class="text-xs font-semibold rounded-full px-2.5 py-1 {{ $property->isVerified() ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $property->isVerified() ? 'Imóvel verificado' : ($property->dossier?->statusLabel() ?? 'Dossiê pendente') }}
                    </span>
                    <span class="text-xs text-slate-400">{{ $property->statusLabel() }}</span>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-400">Nenhum imóvel vinculado ao seu cadastro ainda.</p>
        @endforelse
    </div>

    @if($screenings->isNotEmpty())
        <h2 class="text-lg font-bold text-slate-900 mt-8 mb-4">Análise de inquilino pendente</h2>
        <div class="space-y-3">
            @foreach($screenings as $screening)
                <div class="bg-white rounded-2xl shadow-sm p-5">
                    <p class="font-semibold text-slate-800">{{ $screening->contact?->displayName() }} — {{ $screening->property?->title }}</p>
                    <p class="text-sm text-slate-600 mt-1">Renda declarada: R$ {{ number_format($screening->declared_income ?? 0, 2, ',', '.') }}</p>
                    <p class="text-sm text-slate-600">Resultado de crédito: {{ $screening->credit_result ?? '—' }}</p>
                    @if($screening->lawsuits_notes)
                        <p class="text-sm text-slate-600">Observações: {{ $screening->lawsuits_notes }}</p>
                    @endif
                    <div class="mt-3 flex items-center gap-2">
                        <form action="{{ route('proprietario.screenings.decide', $screening) }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="APPROVED">
                            <button class="rounded-lg bg-emerald-600 text-white text-xs font-semibold px-4 py-2 hover:bg-emerald-700">Aprovar</button>
                        </form>
                        <form action="{{ route('proprietario.screenings.decide', $screening) }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="REJECTED">
                            <button class="rounded-lg bg-white border border-red-200 text-red-600 text-xs font-semibold px-4 py-2 hover:bg-red-50">Recusar</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if($inspections->isNotEmpty())
        <h2 class="text-lg font-bold text-slate-900 mt-8 mb-4">Vistorias para aceite</h2>
        <div class="space-y-3">
            @foreach($inspections as $inspection)
                <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $inspection->typeLabel() }} — {{ $inspection->property?->title }}</p>
                        <p class="text-sm text-slate-500">Realizada em {{ $inspection->performed_at->format('d/m/Y') }}</p>
                    </div>
                    <form action="{{ route('proprietario.inspections.accept', $inspection) }}" method="POST">
                        @csrf
                        <button class="rounded-lg bg-brand-700 text-white text-xs font-semibold px-4 py-2 hover:bg-brand-800">Aceitar laudo</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

    <h2 class="text-lg font-bold text-slate-900 mt-8 mb-4">Manutenção</h2>
    <div class="space-y-3">
        @forelse($maintenance as $request)
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-slate-800">{{ $request->category }} — {{ $request->lease?->property?->title }}</p>
                    <span class="text-xs font-semibold rounded-full px-2.5 py-1 {{ match($request->status) { 'DONE' => 'bg-emerald-50 text-emerald-700', 'IN_PROGRESS' => 'bg-amber-50 text-amber-700', default => 'bg-slate-100 text-slate-600' } }}">
                        {{ $request->statusLabel() }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">{{ $request->description }}</p>
                @if($request->cost && $request->payer === 'OWNER')
                    <p class="text-sm text-slate-600 mt-1">Custo estimado: R$ {{ number_format($request->cost, 2, ',', '.') }}</p>
                    @if(! $request->owner_approved_at)
                        <form action="{{ route('proprietario.maintenance.approve', $request) }}" method="POST" class="mt-2">
                            @csrf
                            <button class="rounded-lg bg-brand-700 text-white text-xs font-semibold px-4 py-2 hover:bg-brand-800">Aprovar orçamento</button>
                        </form>
                    @else
                        <p class="text-xs font-semibold text-emerald-700 mt-1">Orçamento aprovado em {{ $request->owner_approved_at->format('d/m/Y') }}</p>
                    @endif
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-400">Nenhum chamado de manutenção.</p>
        @endforelse
    </div>

    <h2 class="text-lg font-bold text-slate-900 mt-8 mb-4">Repasses recentes</h2>
    <div class="bg-white rounded-2xl shadow-sm divide-y divide-slate-100">
        @forelse($payouts as $payout)
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-800">{{ $payout->leaseCharge->lease->property->title }}</p>
                    <p class="text-xs text-slate-500">{{ $payout->leaseCharge->reference_month->translatedFormat('F \d\e Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-slate-800">R$ {{ number_format($payout->net, 2, ',', '.') }}</p>
                    <p class="text-xs {{ $payout->paid_at ? 'text-emerald-600' : 'text-amber-600' }}">{{ $payout->paid_at ? 'Pago em '.$payout->paid_at->format('d/m/Y') : 'Pendente' }}</p>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-400 p-4">Nenhum repasse ainda.</p>
        @endforelse
    </div>

    <div class="mt-4 flex items-center gap-4">
        <a href="{{ route('proprietario.statement', now()->format('Y-m')) }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Baixar extrato do mês (PDF) →</a>
        <a href="{{ route('proprietario.annual-report', now()->year) }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Informe anual (PDF) →</a>
    </div>
</x-owner-layout>

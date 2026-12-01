<x-tenant-layout title="Meu contrato">
    <h1 class="text-2xl font-bold text-slate-900">Olá, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
    <p class="text-slate-500 text-sm mt-1">Acompanhe seu contrato, cobranças e chamados.</p>

    @if(! $lease)
        <div class="mt-8 bg-white rounded-2xl shadow-sm p-8 text-center text-slate-400">
            Nenhum contrato de locação ativo vinculado ao seu cadastro.
        </div>
    @else
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl shadow-sm p-5 lg:col-span-2">
                <p class="text-xs font-semibold text-slate-500 uppercase">Meu contrato</p>
                <p class="mt-1 font-bold text-slate-800">{{ $lease->property->title }}</p>
                <p class="text-sm text-slate-500">{{ $lease->property->neighborhood }}, {{ $lease->property->city }}</p>
                <p class="text-sm text-slate-600 mt-2">
                    Aluguel R$ {{ number_format($lease->rent_amount, 2, ',', '.') }} · vence dia {{ $lease->due_day }} ·
                    vigência {{ $lease->starts_at->format('d/m/Y') }} até {{ $lease->ends_at->format('d/m/Y') }}
                </p>
                <p class="text-sm text-slate-500">Próximo reajuste: {{ $lease->next_adjustment_at?->format('d/m/Y') ?? '—' }} ({{ $lease->adjustmentIndexLabel() }})</p>
                <a href="{{ route('inquilino.contract-pdf', $lease) }}" class="inline-block mt-3 text-sm font-semibold text-brand-700 hover:text-brand-800">Baixar contrato (PDF) →</a>
            </div>
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase">Status</p>
                <p class="mt-1 font-bold text-emerald-700">{{ $lease->statusLabel() }}</p>
            </div>
        </div>

        <h2 class="text-lg font-bold text-slate-900 mt-8 mb-4">Cobranças</h2>
        <div class="bg-white rounded-2xl shadow-sm divide-y divide-slate-100">
            @forelse($charges as $charge)
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $charge->reference_month->translatedFormat('F \d\e Y') }}</p>
                        <p class="text-xs text-slate-500">Vencimento {{ $charge->due_date->format('d/m/Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-800">R$ {{ number_format($charge->total, 2, ',', '.') }}</p>
                        <span class="text-xs font-semibold rounded-full px-2 py-0.5 {{ match($charge->status) { 'PAID' => 'bg-emerald-50 text-emerald-700', 'LATE' => 'bg-red-50 text-red-700', default => 'bg-amber-50 text-amber-700' } }}">
                            {{ $charge->statusLabel() }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-400 p-4">Nenhuma cobrança gerada ainda.</p>
            @endforelse
        </div>
        <p class="text-xs text-slate-400 mt-2">Em caso de dúvida sobre como pagar, entre em contato com a imobiliária.</p>

        @if($inspections->isNotEmpty())
            <h2 class="text-lg font-bold text-slate-900 mt-8 mb-4">Vistoria</h2>
            <div class="space-y-3">
                @foreach($inspections as $inspection)
                    <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $inspection->typeLabel() }}</p>
                            <p class="text-sm text-slate-500">Realizada em {{ $inspection->performed_at->format('d/m/Y') }}</p>
                        </div>
                        @if(! $inspection->tenant_accepted_at)
                            <form action="{{ route('inquilino.inspections.accept', $inspection) }}" method="POST">
                                @csrf
                                <button class="rounded-lg bg-brand-700 text-white text-xs font-semibold px-4 py-2 hover:bg-brand-800">Aceitar laudo</button>
                            </form>
                        @else
                            <span class="text-xs font-semibold text-emerald-700">Aceito em {{ $inspection->tenant_accepted_at->format('d/m/Y') }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <h2 class="text-lg font-bold text-slate-900 mt-8 mb-4">Manutenção</h2>
        <div class="bg-white rounded-2xl shadow-sm p-5 mb-4">
            <form action="{{ route('inquilino.maintenance.store') }}" method="POST" class="space-y-2">
                @csrf
                <input type="text" name="category" placeholder="Categoria (ex.: elétrica, hidráulica)" required class="w-full rounded-lg border-slate-200 text-sm">
                <textarea name="description" placeholder="Descreva o problema" required class="w-full rounded-lg border-slate-200 text-sm" rows="2"></textarea>
                <select name="priority" class="rounded-lg border-slate-200 text-sm">
                    @foreach(\App\Models\MaintenanceRequest::PRIORITIES as $value => $label)
                        <option value="{{ $value }}" @selected($value === 'MEDIA')>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-slate-800 text-white text-sm font-semibold px-4 py-2 hover:bg-slate-900">Abrir chamado</button>
            </form>
        </div>
        <div class="space-y-3">
            @forelse($maintenance as $request)
                <div class="bg-white rounded-2xl shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-slate-800">{{ $request->category }}</p>
                        <span class="text-xs font-semibold rounded-full px-2.5 py-1 {{ match($request->status) { 'DONE' => 'bg-emerald-50 text-emerald-700', 'IN_PROGRESS' => 'bg-amber-50 text-amber-700', default => 'bg-slate-100 text-slate-600' } }}">
                            {{ $request->statusLabel() }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">{{ $request->description }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-400">Nenhum chamado aberto.</p>
            @endforelse
        </div>
    @endif
</x-tenant-layout>

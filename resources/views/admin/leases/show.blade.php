<x-admin-layout :title="'Locação · '.($lease->property->title ?? '')">
    <a href="{{ route('admin.leases.index') }}" class="text-sm text-brand-700 hover:text-brand-800">&larr; Locações</a>

    <div class="mt-2 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $lease->property->title }}</h1>
        <span class="text-xs font-semibold rounded-full px-2.5 py-1 {{ match($lease->status) { 'ACTIVE' => 'bg-emerald-50 text-emerald-700', 'ENDED' => 'bg-slate-100 text-slate-500', default => 'bg-red-50 text-red-700' } }}">
            {{ $lease->statusLabel() }}
        </span>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs font-semibold text-slate-500 uppercase">Inquilino</p>
            <p class="mt-1 font-semibold text-slate-800">{{ $lease->tenantContact?->displayName() ?? '—' }}</p>
            <p class="text-sm text-slate-500">{{ $lease->tenantContact?->email }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs font-semibold text-slate-500 uppercase">Aluguel e vigência</p>
            <p class="mt-1 font-semibold text-slate-800">R$ {{ number_format($lease->rent_amount, 2, ',', '.') }} / mês</p>
            <p class="text-sm text-slate-500">{{ $lease->starts_at->format('d/m/Y') }} até {{ $lease->ends_at->format('d/m/Y') }} · vence dia {{ $lease->due_day }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs font-semibold text-slate-500 uppercase">Reajuste e garantia</p>
            <p class="mt-1 text-sm text-slate-700">Índice {{ $lease->adjustmentIndexLabel() }}, próximo em {{ $lease->next_adjustment_at?->format('d/m/Y') ?? '—' }}</p>
            <p class="text-sm text-slate-500">Garantia: {{ $lease->guaranteeTypeLabel() ?? 'não informada' }} {{ $lease->guarantee_expires_at ? '· vence '.$lease->guarantee_expires_at->format('d/m/Y') : '' }}</p>
        </div>
    </div>

    <div class="mt-6 bg-white rounded-2xl border border-slate-100 p-5">
        <h2 class="font-semibold text-slate-800 mb-4">Cobranças mensais</h2>
        <div class="divide-y divide-slate-100">
            @forelse($lease->charges as $charge)
                <div class="py-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $charge->reference_month->translatedFormat('F \d\e Y') }}</p>
                            <p class="text-xs text-slate-500">Vencimento {{ $charge->due_date->format('d/m/Y') }} · Total R$ {{ number_format($charge->total, 2, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-semibold rounded-full px-2.5 py-1 {{ match($charge->status) { 'PAID' => 'bg-emerald-50 text-emerald-700', 'LATE' => 'bg-red-50 text-red-700', 'CANCELLED' => 'bg-slate-100 text-slate-500', default => 'bg-amber-50 text-amber-700' } }}">
                                {{ $charge->statusLabel() }}
                            </span>
                            @if(in_array($charge->status, ['OPEN', 'LATE']))
                                @can('finance.manage')
                                    <form action="{{ route('admin.lease-charges.mark-paid', $charge) }}" method="POST">
                                        @csrf
                                        <button class="text-xs font-semibold text-brand-700 hover:text-brand-800">Marcar como paga</button>
                                    </form>
                                @endcan
                            @endif
                        </div>
                    </div>

                    @if($charge->payouts->isNotEmpty())
                        <div class="mt-3 ml-4 pl-4 border-l-2 border-slate-100 space-y-2">
                            @foreach($charge->payouts as $payout)
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-slate-600">
                                        Repasse a {{ $payout->ownerContact?->displayName() ?? 'proprietário' }}:
                                        R$ {{ number_format($payout->net, 2, ',', '.') }}
                                        <span class="text-xs text-slate-400">(bruto R$ {{ number_format($payout->gross, 2, ',', '.') }}, taxa R$ {{ number_format($payout->admin_fee, 2, ',', '.') }})</span>
                                    </span>
                                    @if($payout->paid_at)
                                        <span class="text-xs font-semibold text-emerald-700">Pago em {{ $payout->paid_at->format('d/m/Y') }}</span>
                                    @elseif($charge->status === 'PAID')
                                        @can('finance.manage')
                                            <form action="{{ route('admin.owner-payouts.mark-paid', $payout) }}" method="POST">
                                                @csrf
                                                <button class="text-xs font-semibold text-brand-700 hover:text-brand-800">Marcar repasse como pago</button>
                                            </form>
                                        @endcan
                                    @else
                                        <span class="text-xs text-slate-400">Aguardando pagamento do inquilino</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-400 py-4">Nenhuma cobrança gerada ainda.</p>
            @endforelse
        </div>
    </div>
</x-admin-layout>

<x-admin-layout title="Locações">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Locações</h1>
    </div>

    <form method="GET" class="mt-6 flex flex-wrap gap-3">
        <select name="status" class="rounded-lg border-slate-200 text-sm">
            <option value="">Todos os status</option>
            @foreach(\App\Models\Lease::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-800 text-white text-sm font-semibold px-4 py-2">Filtrar</button>
    </form>

    <div class="mt-6 bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Imóvel</th>
                    <th class="px-4 py-3 text-left">Inquilino</th>
                    <th class="px-4 py-3 text-left">Aluguel</th>
                    <th class="px-4 py-3 text-left">Vigência</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($leases as $lease)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-800">{{ $lease->property?->title ?? 'Imóvel removido' }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $lease->tenantContact?->displayName() ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">R$ {{ number_format($lease->rent_amount, 2, ',', '.') }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $lease->starts_at->format('d/m/Y') }} – {{ $lease->ends_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-semibold rounded-full px-2.5 py-1 {{ match($lease->status) { 'ACTIVE' => 'bg-emerald-50 text-emerald-700', 'ENDED' => 'bg-slate-100 text-slate-500', default => 'bg-red-50 text-red-700' } }}">
                                {{ $lease->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.leases.show', $lease) }}" class="text-brand-700 hover:text-brand-800 text-xs font-semibold">Ver contrato</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Nenhum contrato de locação ainda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $leases->links() }}</div>
</x-admin-layout>

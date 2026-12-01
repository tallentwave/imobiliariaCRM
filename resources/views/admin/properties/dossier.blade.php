<x-admin-layout :title="'Dossiê · '.$property->title">
    <div class="flex items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.properties.edit', $property) }}" class="text-sm text-brand-700 hover:text-brand-800">&larr; {{ $property->title }}</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Dossiê de Segurança</h1>
            <p class="text-slate-500 text-sm mt-1">Documentos que precisam estar OK para o imóvel ganhar o selo "Imóvel Verificado" e poder ficar ativo na captação, no site e nos portais.</p>
        </div>
    </div>

    <div class="mt-6 rounded-2xl border p-5 @class([
        'bg-emerald-50 border-emerald-200' => $dossier->status === 'APPROVED',
        'bg-red-50 border-red-200' => $dossier->status === 'REJECTED',
        'bg-amber-50 border-amber-200' => ! in_array($dossier->status, ['APPROVED', 'REJECTED']),
    ])">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-slate-800">Status do dossiê: {{ $dossier->statusLabel() }}</p>
                @if($dossier->status === 'APPROVED')
                    <p class="text-sm text-slate-600 mt-1">
                        Imóvel verificado{{ $dossier->valid_until ? ' até '.$dossier->valid_until->format('d/m/Y') : ', sem data de validade definida' }}.
                        Aprovado por {{ $dossier->reviewedBy?->name ?? '—' }} em {{ $dossier->approved_at?->format('d/m/Y') }}.
                    </p>
                @elseif($dossier->status === 'REJECTED')
                    <p class="text-sm text-slate-600 mt-1">Motivo: {{ $dossier->notes }}</p>
                @else
                    <p class="text-sm text-slate-600 mt-1">Marque cada item como OK ou Não se aplica para poder aprovar o dossiê.</p>
                @endif
            </div>

            @can('decide', $dossier)
                <div class="flex items-center gap-2">
                    <form action="{{ route('admin.properties.dossier.approve', $property) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-emerald-600 text-white text-sm font-semibold px-4 py-2 hover:bg-emerald-700">
                            Aprovar dossiê
                        </button>
                    </form>
                    <button type="button" onclick="document.getElementById('reject-dossier-modal').classList.remove('hidden')" class="rounded-lg bg-white border border-red-200 text-red-600 text-sm font-semibold px-4 py-2 hover:bg-red-50">
                        Rejeitar
                    </button>
                </div>
            @endcan
        </div>
    </div>

    <div class="mt-6 space-y-4">
        @foreach($dossier->items as $item)
            <div class="bg-white rounded-2xl border border-slate-100 p-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-slate-800">{{ $item->typeLabel() }}</p>

                        @can('manageItems', $dossier)
                            <form action="{{ route('admin.dossier-items.update', $item) }}" method="POST" class="mt-3 grid grid-cols-1 sm:grid-cols-4 gap-3">
                                @csrf @method('PATCH')
                                <div>
                                    <label class="text-xs font-medium text-slate-500">Status</label>
                                    <select name="status" class="mt-1 w-full rounded-lg border-slate-200 text-sm">
                                        @foreach(\App\Models\DossierItem::STATUSES as $value => $label)
                                            <option value="{{ $value }}" @selected($item->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-medium text-slate-500">Emitido em</label>
                                    <input type="date" name="issued_at" value="{{ $item->issued_at?->format('Y-m-d') }}" class="mt-1 w-full rounded-lg border-slate-200 text-sm">
                                </div>
                                <div>
                                    <label class="text-xs font-medium text-slate-500">Válido até</label>
                                    <input type="date" name="expires_at" value="{{ $item->expires_at?->format('Y-m-d') }}" class="mt-1 w-full rounded-lg border-slate-200 text-sm">
                                </div>
                                <div class="flex items-end">
                                    <button type="submit" class="w-full rounded-lg bg-slate-800 text-white text-sm font-semibold px-3 py-2 hover:bg-slate-900">Salvar</button>
                                </div>
                                <div class="sm:col-span-4">
                                    <label class="text-xs font-medium text-slate-500">Observações</label>
                                    <input type="text" name="notes" value="{{ $item->notes }}" maxlength="500" class="mt-1 w-full rounded-lg border-slate-200 text-sm" placeholder="Ex.: aguardando 2ª via com o proprietário">
                                </div>
                            </form>
                        @else
                            <p class="text-xs text-slate-500 mt-1">
                                Status: {{ $item->statusLabel() }}
                                @if($item->expires_at) · válido até {{ $item->expires_at->format('d/m/Y') }} @endif
                            </p>
                        @endcan
                    </div>

                    <span @class([
                        'rounded-full text-xs font-semibold px-3 py-1 whitespace-nowrap',
                        'bg-emerald-100 text-emerald-700' => $item->status === 'OK',
                        'bg-red-100 text-red-700' => $item->status === 'ISSUE',
                        'bg-slate-100 text-slate-600' => $item->status === 'NA',
                        'bg-amber-100 text-amber-700' => $item->status === 'PENDING',
                    ])>{{ $item->statusLabel() }}</span>
                </div>

                <div class="mt-4 border-t border-slate-50 pt-4">
                    @forelse($item->documents as $document)
                        <div class="flex items-center justify-between py-1.5">
                            <a href="{{ route('admin.documents.download', $document) }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">{{ $document->name }}</a>
                            @can('manageItems', $dossier)
                                <form action="{{ route('admin.documents.destroy', $document) }}" method="POST" onsubmit="return confirm('Remover este documento?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-500 hover:text-red-700">Excluir</button>
                                </form>
                            @endcan
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Nenhum documento anexado.</p>
                    @endforelse

                    @can('manageItems', $dossier)
                        <form action="{{ route('admin.dossier-items.documents.store', $item) }}" method="POST" enctype="multipart/form-data" class="mt-2 flex items-center gap-3">
                            @csrf
                            <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png" class="text-xs flex-1">
                            <button type="submit" class="rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold px-3 py-2 hover:bg-slate-200 whitespace-nowrap">Enviar</button>
                        </form>
                    @endcan
                </div>
            </div>
        @endforeach
    </div>

    @can('decide', $dossier)
        <div id="reject-dossier-modal" class="hidden fixed inset-0 bg-black/40 z-40 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl p-6 max-w-md w-full">
                <h3 class="font-semibold text-slate-800">Rejeitar dossiê</h3>
                <form action="{{ route('admin.properties.dossier.reject', $property) }}" method="POST" class="mt-4">
                    @csrf
                    <label class="text-xs font-medium text-slate-500">Motivo</label>
                    <textarea name="notes" required maxlength="500" rows="3" class="mt-1 w-full rounded-lg border-slate-200 text-sm"></textarea>
                    <div class="mt-4 flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('reject-dossier-modal').classList.add('hidden')" class="rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Cancelar</button>
                        <button type="submit" class="rounded-lg bg-red-600 text-white text-sm font-semibold px-4 py-2 hover:bg-red-700">Rejeitar dossiê</button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
</x-admin-layout>

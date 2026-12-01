<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1e293b; }
        h1 { font-size: 18px; margin-bottom: 0; }
        p.sub { color: #64748b; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 8px; text-align: left; vertical-align: top; }
        th { width: 220px; background: #f1f5f9; font-size: 11px; text-transform: uppercase; color: #475569; }
        .notice { margin-top: 24px; padding: 12px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Resumo do contrato de locação</h1>
    <p class="sub">Imóvel: {{ $lease->property->title }} — {{ $lease->property->neighborhood }}, {{ $lease->property->city }}/{{ $lease->property->state }}</p>

    <table>
        <tr><th>Inquilino</th><td>{{ $lease->tenantContact->displayName() }}</td></tr>
        <tr><th>Vigência</th><td>{{ $lease->starts_at->format('d/m/Y') }} até {{ $lease->ends_at->format('d/m/Y') }}</td></tr>
        <tr><th>Valor do aluguel</th><td>R$ {{ number_format($lease->rent_amount, 2, ',', '.') }}</td></tr>
        <tr><th>Dia de vencimento</th><td>Dia {{ $lease->due_day }} de cada mês</td></tr>
        <tr><th>Índice de reajuste</th><td>{{ $lease->adjustmentIndexLabel() }}</td></tr>
        <tr><th>Próximo reajuste</th><td>{{ $lease->next_adjustment_at?->format('d/m/Y') ?? '—' }}</td></tr>
        <tr><th>Garantia</th><td>{{ $lease->guaranteeTypeLabel() ?? 'não informada' }}</td></tr>
        <tr><th>Status</th><td>{{ $lease->statusLabel() }}</td></tr>
    </table>

    <div class="notice">
        Este documento é um resumo gerado automaticamente a partir dos dados cadastrados no sistema, apenas para
        referência. Ele não substitui o contrato de locação assinado entre as partes, que é o documento legalmente
        válido em caso de divergência.
    </div>

    <p class="sub" style="margin-top: 24px;">Documento gerado automaticamente em {{ now()->format('d/m/Y H:i') }}.</p>
</body>
</html>

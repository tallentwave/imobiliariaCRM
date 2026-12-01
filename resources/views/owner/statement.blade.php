<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1e293b; }
        h1 { font-size: 18px; margin-bottom: 0; }
        p.sub { color: #64748b; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 8px; text-align: left; }
        th { background: #f1f5f9; font-size: 11px; text-transform: uppercase; color: #475569; }
        .total { font-weight: bold; }
        tfoot td { border-top: 2px solid #1e293b; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Extrato de repasses — {{ $start->translatedFormat('F \d\e Y') }}</h1>
    <p class="sub">{{ $contact->displayName() }}</p>

    <table>
        <thead>
            <tr>
                <th>Imóvel</th>
                <th>Bruto</th>
                <th>Taxa de administração</th>
                <th>Líquido</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payouts as $payout)
                <tr>
                    <td>{{ $payout->leaseCharge->lease->property->title }}</td>
                    <td>R$ {{ number_format($payout->gross, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($payout->admin_fee, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($payout->net, 2, ',', '.') }}</td>
                    <td>{{ $payout->paid_at ? 'Pago em '.$payout->paid_at->format('d/m/Y') : 'Pendente' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Nenhum repasse neste período.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td>Total</td>
                <td>R$ {{ number_format($payouts->sum('gross'), 2, ',', '.') }}</td>
                <td>R$ {{ number_format($payouts->sum('admin_fee'), 2, ',', '.') }}</td>
                <td>R$ {{ number_format($payouts->sum('net'), 2, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <p class="sub" style="margin-top: 24px;">Documento gerado automaticamente em {{ now()->format('d/m/Y H:i') }}.</p>
</body>
</html>

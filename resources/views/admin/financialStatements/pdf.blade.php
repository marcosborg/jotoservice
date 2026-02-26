<!doctype html>
<html lang="pt">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Extrato Financeiro</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1, h2, h3 { margin: 0 0 8px 0; }
        .muted { color: #6b7280; }
        .mb-12 { margin-bottom: 12px; }
        .mb-16 { margin-bottom: 16px; }
        .mb-20 { margin-bottom: 20px; }
        .right { text-align: right; }
        .chip { display: inline-block; padding: 4px 8px; border: 1px solid #d1d5db; border-radius: 3px; font-size: 10px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; }
        thead th { background: #f3f4f6; }
        .no-border td { border: 0; padding: 0; }
        .section-title { background: #111827; color: #fff; padding: 8px 10px; font-size: 11px; text-transform: uppercase; }
        .result { font-size: 18px; font-weight: 700; }
    </style>
</head>
<body>
    <table class="no-border mb-16">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                <h1>Extrato Financeiro TVDE</h1>
                <div class="muted">Periodo: {{ $tvde_week->start_date }} ate {{ $tvde_week->end_date }}</div>
                <div class="muted">Gerado em: {{ now()->format('Y-m-d H:i') }}</div>
            </td>
            <td style="width: 40%; vertical-align: top;" class="right">
                <span class="chip">Motorista: {{ $driver->name }}</span>
            </td>
        </tr>
    </table>

    <table class="mb-16">
        <thead>
            <tr>
                <th style="width: 50%;">Empresa</th>
                <th style="width: 50%;">Motorista</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ $company->name }}</strong><br>
                    NIF: {{ $company->vat }}<br>
                    {{ $company->address }}, {{ $company->zip }}<br>
                    {{ $company->location }}<br>
                    {{ $company->email }}
                </td>
                <td>
                    <strong>{{ $driver->name }}</strong><br>
                    {{ $driver->address }} {{ $driver->zip }}<br>
                    {{ $driver->city }}<br>
                    {{ $driver->phone }}<br>
                    {{ $driver->email }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Resumo de resultados</div>
    <table class="mb-20">
        <tbody>
            <tr>
                <th>Ganhos brutos (sem gorjeta)</th>
                <td class="right">{{ number_format($total_earnings_no_tip, 2) }} EUR</td>
                <th>Total gorjetas</th>
                <td class="right">{{ number_format($total_tips, 2) }} EUR</td>
            </tr>
            <tr>
                <th>Creditos</th>
                <td class="right">{{ number_format($gross_credits, 2) }} EUR</td>
                <th>Debitos</th>
                <td class="right">{{ number_format($gross_debts, 2) }} EUR</td>
            </tr>
            <tr>
                <th colspan="3">Valor final a pagar</th>
                <td class="right result">{{ number_format($final_total, 2) }} EUR</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Extrato por operador</div>
    <table class="mb-20">
        <thead>
            <tr>
                <th>Origem</th>
                <th class="right">Bruto</th>
                <th class="right">Taxa (%)</th>
                <th class="right">Liquido</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Uber (ganhos)</td>
                <td class="right">{{ number_format((float)$total_earnings_uber, 2) }} EUR</td>
                <td class="right">{{ $contract_type_rank ? $contract_type_rank->percent : 0 }}</td>
                <td class="right">{{ number_format((float)$total_uber, 2) }} EUR</td>
            </tr>
            <tr>
                <td>Bolt (ganhos)</td>
                <td class="right">{{ number_format((float)$total_earnings_bolt, 2) }} EUR</td>
                <td class="right">{{ $contract_type_rank ? $contract_type_rank->percent : 0 }}</td>
                <td class="right">{{ number_format((float)$total_bolt, 2) }} EUR</td>
            </tr>
            <tr>
                <td>Uber (gorjetas)</td>
                <td class="right">{{ number_format((float)$total_tips_uber, 2) }} EUR</td>
                <td class="right">{{ number_format((float)$uber_tip_percent, 2) }}</td>
                <td class="right">{{ number_format((float)$uber_tip_after_vat, 2) }} EUR</td>
            </tr>
            <tr>
                <td>Bolt (gorjetas)</td>
                <td class="right">{{ number_format((float)$total_tips_bolt, 2) }} EUR</td>
                <td class="right">{{ number_format((float)$bolt_tip_percent, 2) }}</td>
                <td class="right">{{ number_format((float)$bolt_tip_after_vat, 2) }} EUR</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Detalhe de atividades importadas</div>
    <table class="mb-20">
        <thead>
            <tr>
                <th>Plataforma</th>
                <th>Codigo</th>
                <th class="right">Gorjeta</th>
                <th class="right">Total</th>
                <th class="right">Sem gorjeta</th>
            </tr>
        </thead>
        <tbody>
            @foreach($uber_activities as $activity)
            <tr>
                <td>Uber</td>
                <td>{{ $activity->driver_code }}</td>
                <td class="right">{{ number_format((float)$activity->earnings_one, 2) }} EUR</td>
                <td class="right">{{ number_format((float)$activity->earnings_two, 2) }} EUR</td>
                <td class="right">{{ number_format((float)$activity->earnings_two - (float)$activity->earnings_one, 2) }} EUR</td>
            </tr>
            @endforeach
            @foreach($bolt_activities as $activity)
            <tr>
                <td>Bolt</td>
                <td>{{ $activity->driver_code }}</td>
                <td class="right">{{ number_format((float)$activity->earnings_one, 2) }} EUR</td>
                <td class="right">{{ number_format((float)$activity->earnings_two, 2) }} EUR</td>
                <td class="right">{{ number_format((float)$activity->earnings_two - (float)$activity->earnings_one, 2) }} EUR</td>
            </tr>
            @endforeach
            @if($uber_activities->isEmpty() && $bolt_activities->isEmpty())
            <tr>
                <td colspan="5" class="right muted">Sem atividades para este periodo.</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="section-title">Abastecimentos e Via Verde (detalhe)</div>
    <table class="mb-12">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Data/Hora</th>
                <th class="right">Quantidade</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($electric_transactions as $tx)
            <tr>
                <td>Eletrico</td>
                <td>{{ $tx->created_at }}</td>
                <td class="right">{{ number_format((float)$tx->amount, 2) }} kWh</td>
                <td class="right">{{ number_format((float)$tx->total, 2) }} EUR</td>
            </tr>
            @endforeach
            @foreach($combustion_transactions as $tx)
            <tr>
                <td>Combustivel</td>
                <td>{{ $tx->created_at }}</td>
                <td class="right">{{ number_format((float)$tx->amount, 2) }} L</td>
                <td class="right">{{ number_format((float)$tx->total, 2) }} EUR</td>
            </tr>
            @endforeach
            @foreach($toll_transactions as $tx)
            <tr>
                <td>Via Verde</td>
                <td>{{ $tx->created_at }}</td>
                <td class="right">-</td>
                <td class="right">{{ number_format((float)$tx->total, 2) }} EUR</td>
            </tr>
            @endforeach
            @if($electric_transactions->isEmpty() && $combustion_transactions->isEmpty() && $toll_transactions->isEmpty())
            <tr>
                <td colspan="4" class="right muted">Sem movimentos de abastecimento ou Via Verde.</td>
            </tr>
            @endif
        </tbody>
    </table>

    <table class="mb-20">
        <thead>
            <tr>
                <th>Resumo</th>
                <th class="right">Valor</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total abastecimento eletrico</td>
                <td class="right">{{ $electric_expenses ? number_format((float)$electric_expenses['value'], 2) : number_format(0,2) }} EUR</td>
            </tr>
            <tr>
                <td>Total abastecimento combustivel</td>
                <td class="right">{{ $combustion_expenses ? number_format((float)$combustion_expenses['value'], 2) : number_format(0,2) }} EUR</td>
            </tr>
            <tr>
                <td>Total Via Verde</td>
                <td class="right">{{ number_format((float)$toll_payments, 2) }} EUR</td>
            </tr>
            <tr>
                <td>Racio eletrico sobre ganhos</td>
                <td class="right">{{ number_format((float)$electric_racio, 2) }} %</td>
            </tr>
            <tr>
                <td>Racio combustivel sobre ganhos</td>
                <td class="right">{{ number_format((float)$combustion_racio, 2) }} %</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Outros ajustes e deducoes</div>
    <table>
        <thead>
            <tr>
                <th>Descricao</th>
                <th class="right">Credito</th>
                <th class="right">Debito</th>
            </tr>
        </thead>
        <tbody>
            @foreach($adjustments as $adjustment)
            <tr>
                <td>{{ $adjustment->name }}</td>
                <td class="right">{{ $adjustment->type == 'refund' ? number_format((float)$adjustment->amount, 2).' EUR' : '-' }}</td>
                <td class="right">{{ $adjustment->type == 'deduct' ? number_format((float)$adjustment->amount, 2).' EUR' : '-' }}</td>
            </tr>
            @endforeach
            <tr>
                <td>Taxa administrativa</td>
                <td class="right">-</td>
                <td class="right">{{ number_format((float)$txt_admin, 2) }} EUR</td>
            </tr>
        </tbody>
    </table>
</body>
</html>

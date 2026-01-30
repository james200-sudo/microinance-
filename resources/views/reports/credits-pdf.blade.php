<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rapport Crédits - Admin</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            color: #2563EB;
            text-transform: uppercase;
            margin: 0;
        }

        .subtitle {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }

        .summary-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .summary-card {
            display: table-cell;
            width: 25%;
            padding: 10px;
            border: 1px solid #ddd;
            background: #f9fafb;
            text-align: center;
        }

        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #111;
            display: block;
            margin-top: 5px;
        }

        .summary-label {
            font-size: 10px;
            text-transform: uppercase;
            color: #666;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #f3f4f6;
            text-align: left;
            padding: 6px;
            font-size: 9px;
            text-transform: uppercase;
            border-bottom: 1px solid #aaa;
        }

        td {
            padding: 6px;
            border-bottom: 1px solid #eee;
            font-size: 10px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">Rapport Général des Crédits</div>
        <div class="subtitle">Analyse du portefeuille - Généré le {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <!-- Summary -->
    <div class="summary-grid">
        <div class="summary-card">
            <span class="summary-label">Demandes en Attente</span>
            <span class="summary-value">{{ $summary['total_demandes'] }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Crédits Actifs</span>
            <span class="summary-value">{{ $summary['total_actifs'] }}</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Montant Total Approuvé</span>
            <span class="summary-value">{{ number_format($summary['montant_total_approuve'], 0, ',', ' ') }} XAF</span>
        </div>
        <div class="summary-card">
            <span class="summary-label">Taux Remboursement</span>
            @php
                $rate =
                    $summary['montant_total_approuve'] > 0
                        ? ($summary['montant_total_rembourse'] / $summary['montant_total_approuve']) * 100
                        : 0;
            @endphp
            <span class="summary-value">{{ number_format($rate, 1) }}%</span>
        </div>
    </div>

    <!-- List -->
    <h3>Liste Complète des Crédits</h3>
    <table>
        <thead>
            <tr>
                <th>N° Crédit</th>
                <th>Client</th>
                <th class="text-right">Montant</th>
                <th class="text-center">Durée</th>
                <th class="text-center">Statut</th>
                <th class="text-center">Progression</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($credits as $credit)
                <tr>
                    <td>{{ $credit->credit_number }}</td>
                    <td>{{ $credit->client->full_name }}</td>
                    <td class="text-right font-bold">{{ number_format($credit->amount, 0, ',', ' ') }}</td>
                    <td class="text-center">{{ $credit->duration_months }} m</td>
                    <td class="text-center">{{ ucfirst($credit->status) }}</td>
                    <td class="text-center">
                        {{ $credit->total_to_repay > 0 ? round(($credit->amount_paid / $credit->total_to_repay) * 100) : 0 }}%
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Microfinance App - Rapport Interne Confidentiel
    </div>
</body>

</html>

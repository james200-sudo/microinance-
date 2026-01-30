<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Mes Crédits</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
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
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #f3f4f6;
            text-align: left;
            padding: 8px;
            font-size: 10px;
            text-transform: uppercase;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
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
            font-size: 10px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">Liste des Crédits</div>
        <div class="subtitle">Client : {{ $client->full_name }} ({{ $client->account_number }})</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Référence</th>
                <th>Compte</th>
                <th class="text-right">Montant (XAF)</th>
                <th class="text-center">Taux</th>
                <th class="text-center">Durée</th>
                <th class="text-center">Statut</th>
                <th class="text-right">Reste à Payer</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($credits as $credit)
                <tr>
                    <td>{{ $credit->credit_number }}</td>
                    <td>{{ $credit->account->numero_compte }}</td>
                    <td class="text-right font-bold">{{ number_format($credit->amount, 0, ',', ' ') }}</td>
                    <td class="text-center">{{ $credit->interest_rate }}%</td>
                    <td class="text-center">{{ $credit->duration_months }} mois</td>
                    <td class="text-center">{{ ucfirst($credit->status) }}</td>
                    <td class="text-right">{{ number_format($credit->balance_remaining, 0, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Généré le {{ now()->format('d/m/Y H:i') }}
    </div>
</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Rapport Transactions - Admin</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            color: #2563EB;
            text-transform: uppercase;
            margin: 0;
        }

        .subtitle {
            font-size: 9px;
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
            padding: 5px;
            font-size: 9px;
            text-transform: uppercase;
            border-bottom: 1px solid #aaa;
        }

        td {
            padding: 5px;
            border-bottom: 1px solid #eee;
            font-size: 9px;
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

        .type-badge {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">Historique des Transactions</div>
        <div class="subtitle">Rapport généré le {{ now()->format('d/m/Y H:i') }}</div>
        @if (request('type') || request('status') || request('date_from'))
            <div class="subtitle" style="margin-top: 2px; color: #888;">
                Filtres:
                {{ request('type') ? 'Type: ' . ucfirst(request('type')) : '' }}
                {{ request('status') ? ' | Statut: ' . ucfirst(request('status')) : '' }}
                {{ request('date_from') ? ' | Depuis: ' . request('date_from') : '' }}
                {{ request('date_to') ? ' | Jusqu\'au: ' . request('date_to') : '' }}
            </div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="12%">Date</th>
                <th width="12%">N° Ref</th>
                <th width="10%">Type</th>
                <th width="12%" class="text-right">Montant</th>
                <th width="12%">Compte</th>
                <th width="20%">Client</th>
                <th width="10%" class="text-center">Statut</th>
                <th width="12%">Agent</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $t)
                <tr>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->transaction_number }}</td>
                    <td><span class="type-badge">{{ ucfirst($t->transaction_type) }}</span></td>
                    <td class="text-right font-bold">{{ number_format($t->amount, 0, ',', ' ') }}</td>
                    <td>{{ $t->account->numero_compte ?? '-' }}</td>
                    <td>{{ $t->account->client->full_name ?? 'N/A' }}</td>
                    <td class="text-center">{{ ucfirst($t->status) }}</td>
                    <td>{{ $t->agent->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Microfinance App - Rapport Interne Confidentiel
    </div>
</body>

</html>

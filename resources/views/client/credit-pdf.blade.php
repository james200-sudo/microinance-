<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Dossier Crédit #{{ $credit->credit_number }}</title>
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

        .logo {
            max-width: 150px;
            margin-bottom: 10px;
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

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            background-color: #f3f4f6;
            padding: 5px 10px;
            border-left: 4px solid #2563EB;
            margin-bottom: 10px;
        }

        .grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .col {
            display: table-cell;
            vertical-align: top;
            padding-right: 15px;
        }

        .label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            font-weight: bold;
        }

        .value {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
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

        .status-badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            text-transform: uppercase;
            font-weight: bold;
            display: inline-block;
        }

        .status-paid {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .status-pending {
            background-color: #f3f4f6;
            color: #4b5563;
            border: 1px solid #e5e7eb;
        }

        .footer {
            margin-top: 40px;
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
        <div class="title">Fiche de Crédit & Échéancier</div>
        <div class="subtitle">Dossier N° {{ $credit->credit_number }}</div>
    </div>

    <div class="section">
        <div class="grid">
            <div class="col">
                <div class="section-title">Emprunteur</div>
                <div class="label">Nom et Prénoms</div>
                <div class="value">{{ $credit->client->full_name }}</div>
                <div class="label">N° Compte</div>
                <div class="value">{{ $credit->account->numero_compte }}</div>
                <div class="label">Adresse</div>
                <div class="value">{{ $credit->client->address ?? 'N/A' }}</div>
            </div>
            <div class="col">
                <div class="section-title">Détails du Prêt</div>
                <div class="grid">
                    <div class="col">
                        <div class="label">Montant Accepté</div>
                        <div class="value">{{ number_format($credit->amount, 0, ',', ' ') }} XAF</div>
                        <div class="label">Taux d'Intérêt</div>
                        <div class="value">{{ $credit->interest_rate }}%</div>
                    </div>
                    <div class="col">
                        <div class="label">Date de Décaissement</div>
                        <div class="value">
                            {{ $credit->disbursement_date ? \Carbon\Carbon::parse($credit->disbursement_date)->format('d/m/Y') : '-' }}
                        </div>
                        <div class="label">Durée</div>
                        <div class="value">{{ $credit->duration_months }} Mois</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">État d'Avancement</div>
        <div class="grid">
            <div class="col">
                <div class="label">Total à Rembourser</div>
                <div class="value">{{ number_format($credit->total_to_repay, 0, ',', ' ') }} XAF</div>
            </div>
            <div class="col">
                <div class="label">Total Payé</div>
                <div class="value" style="color: #059669;">{{ number_format($credit->amount_paid, 0, ',', ' ') }} XAF
                </div>
            </div>
            <div class="col">
                <div class="label">Reste à Payer</div>
                <div class="value" style="color: #dc2626;">
                    {{ number_format($credit->balance_remaining, 0, ',', ' ') }} XAF</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Tableau d'Amortissement</div>
        <table>
            <thead>
                <tr>
                    <th width="5%">N°</th>
                    <th width="15%">Date</th>
                    <th width="20%" class="text-right">Montant (XAF)</th>
                    <th width="20%" class="text-right">Principal (XAF)</th>
                    <th width="20%" class="text-right">Intérêts (XAF)</th>
                    <th width="20%" class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedule as $item)
                    <tr>
                        <td class="text-center">{{ $item->numero_echeance }}</td>
                        <td>{{ $item->date_echeance->format('d/m/Y') }}</td>
                        <td class="text-right font-bold">{{ number_format($item->amount, 0, ',', ' ') }}</td>
                        <td class="text-right">{{ number_format($item->principal_amount, 0, ',', ' ') }}</td>
                        <td class="text-right">{{ number_format($item->interest_amount, 0, ',', ' ') }}</td>
                        <td class="text-center">
                            <span
                                class="status-badge {{ $item->status === 'paid' ? 'status-paid' : 'status-pending' }}">
                                {{ match ($item->status) {'paid' => 'Payé','partially_paid' => 'Partiel',default => 'À payer'} }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }}.<br />
        Microfinance App - Tous droits réservés.
    </div>
</body>

</html>

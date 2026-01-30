<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Reçu de Transaction - {{ $transaction->transaction_number }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.3;
            margin: 0;
            padding: 10px;
            font-size: 11px;
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #2563eb;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .logo {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            text-transform: uppercase;
        }

        .company-info {
            font-size: 9px;
            color: #666;
        }

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
            text-transform: uppercase;
            color: #1e40af;
        }

        .info-grid {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .info-grid td {
            padding: 4px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .label {
            font-weight: bold;
            color: #4b5563;
            width: 45%;
        }

        .value {
            text-align: right;
            font-weight: 500;
        }

        .amount-section {
            background-color: #f8fafc;
            padding: 10px;
            border-radius: 6px;
            margin-top: 15px;
            border: 1px solid #e2e8f0;
        }

        .amount-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 5px;
        }

        .signature-box {
            margin-top: 30px;
            width: 100%;
        }

        .signature-label {
            font-size: 10px;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo">E-EMF Microfinance</div>
        <div class="company-info">
            BP 1234, Yaoundé, Cameroun | Tél: +237 600 000 000 | Email: contact@e-emf.cm
        </div>
    </div>

    <div class="receipt-title">Reçu de
        {{ ucfirst($transaction->transaction_type === 'depot' ? 'Dépôt' : ($transaction->transaction_type === 'retrait' ? 'Retrait' : $transaction->transaction_type)) }}
    </div>

    <table class="info-grid">
        <tr>
            <td class="label">Référence :</td>
            <td class="value">{{ $transaction->transaction_number }}</td>
        </tr>
        <tr>
            <td class="label">Date & Heure :</td>
            <td class="value">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="label">Client :</td>
            <td class="value">{{ $transaction->account->client->first_name }}
                {{ $transaction->account->client->last_name }}</td>
        </tr>
        <tr>
            <td class="label">Numéro de Compte :</td>
            <td class="value">{{ $transaction->account->account_number }}</td>
        </tr>
        <tr>
            <td class="label">Moyen de Paiement :</td>
            <td class="value">{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</td>
        </tr>
        <tr>
            <td class="label">Statut :</td>
            <td class="value">
                <span class="badge badge-success">{{ $transaction->status }}</span>
            </td>
        </tr>
    </table>

    <div class="amount-section">
        <table style="width: 100%;">
            <tr>
                <td style="font-size: 11px; color: #666;">Montant de l'Opération :</td>
                <td style="text-align: right; font-size: 18px; font-weight: 800; color: #1e40af;">
                    {{ number_format($transaction->amount, 0, ',', ' ') }} XAF
                </td>
            </tr>
        </table>
    </div>

    <table class="info-grid" style="margin-top: 15px;">
        <tr>
            <td class="label">Solde Précédent :</td>
            <td class="value">{{ number_format($transaction->balance_before, 0, ',', ' ') }} XAF</td>
        </tr>
        <tr>
            <td class="label">Nouveau Solde :</td>
            <td class="value" style="font-weight: bold;">{{ number_format($transaction->balance_after, 0, ',', ' ') }}
                XAF</td>
        </tr>
    </table>

    @if ($transaction->description)
        <div style="margin-top: 10px; font-size: 10px;">
            <strong>Note :</strong> {{ $transaction->description }}
        </div>
    @endif

    <table class="signature-box">
        <tr>
            <td style="width: 50%;">
                <div class="signature-label">Le Client</div>
                <div style="height: 40px;"></div>
                <div style="border-top: 1px dotted #ccc; width: 80%;"></div>
            </td>
            <td style="width: 50%; text-align: right;">
                <div class="signature-label">Le Caissier (Agent: {{ $transaction->agent->name ?? 'Système' }})</div>
                <div style="height: 40px;"></div>
                <div style="border-top: 1px dotted #ccc; width: 80%; display: inline-block;"></div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Ceci est un document officiel généré automatiquement. Toute modification manuelle l'invalide.
        <br>Merci de votre confiance !
    </div>
</body>

</html>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Reçu de Paiement - {{ $creditPayment->transaction_id }}</title>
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

    <div class="receipt-title">Reçu de Remboursement Crédit</div>

    <table class="info-grid">
        <tr>
            <td class="label">N° Transaction :</td>
            <td class="value">{{ $creditPayment->transaction_id ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Date & Heure :</td>
            <td class="value">{{ $creditPayment->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="label">Client :</td>
            <td class="value">{{ $creditPayment->credit->client->full_name }}</td>
        </tr>
        <tr>
            <td class="label">Dossier Crédit :</td>
            <td class="value">{{ $creditPayment->credit->credit_number }}</td>
        </tr>
        <tr>
            <td class="label">Type de Paiement :</td>
            <td class="value">{{ $creditPayment->type === 'actual_payment' ? 'Remboursement' : 'Échéance Planifiée' }}
            </td>
        </tr>
        @if ($creditPayment->numero_echeance)
            <tr>
                <td class="label">Concerne Échéance :</td>
                <td class="value">N° {{ $creditPayment->numero_echeance }}</td>
            </tr>
        @endif
        <tr>
            <td class="label">Moyen de Paiement :</td>
            <td class="value">{{ ucfirst(str_replace('_', ' ', $creditPayment->payment_method)) }}</td>
        </tr>
    </table>

    <div class="amount-section">
        <table style="width: 100%;">
            <tr>
                <td style="font-size: 11px; color: #666;">Montant Versé :</td>
                <td style="text-align: right; font-size: 18px; font-weight: 800; color: #1e40af;">
                    {{ number_format($creditPayment->amount, 0, ',', ' ') }} XAF
                </td>
            </tr>
        </table>
    </div>

    <table class="info-grid" style="margin-top: 15px;">
        <tr>
            <td class="label">Reste à Payer (Dossier) :</td>
            <td class="value" style="font-weight: bold;">
                {{ number_format($creditPayment->credit->balance_remaining, 0, ',', ' ') }} XAF</td>
        </tr>
    </table>

    @if ($creditPayment->notes)
        <div style="margin-top: 10px; font-size: 10px;">
            <strong>Note :</strong> {{ $creditPayment->notes }}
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
                <div class="signature-label">Le Caissier (Agent: {{ $creditPayment->performer->name ?? 'Système' }})
                </div>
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

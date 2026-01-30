<?php

namespace App\Exports;

use App\Models\Credit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientCreditsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $clientId;

    public function __construct($clientId)
    {
        $this->clientId = $clientId;
    }

    public function collection()
    {
        return Credit::where('client_id', $this->clientId)
            ->with('account')
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'Référence Crédit',
            'Compte',
            'Montant (XAF)',
            'Taux Intérêt (%)',
            'Durée (Mois)',
            'Montant Mensuel (XAF)',
            'Total à Rembourser (XAF)',
            'Montant Déjà Payé (XAF)',
            'Reste à Payer (XAF)',
            'Statut',
            'Date Demande',
        ];
    }

    public function map($credit): array
    {
        return [
            $credit->credit_number ?? ('CR-' . $credit->id),
            $credit->account?->numero_compte ?? '-',
            $credit->amount,
            $credit->interest_rate,
            $credit->duration_months,
            $credit->monthly_payment ?? 0,
            $credit->total_to_repay,
            $credit->amount_paid ?? 0,
            $credit->balance_remaining,
            $this->formatStatus($credit->status),
            $credit->created_at->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2563EB']]],
        ];
    }

    private function formatStatus($status)
    {
        return match ($status) {
            'active' => 'Actif',
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'disbursed' => 'Décaissé',
            'completed' => 'Terminé',
            'rejected' => 'Rejeté',
            'defaulted' => 'En défaut',
            default => ucfirst($status),
        };
    }
}

<?php

namespace App\Exports;

use App\Models\Credit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CreditDetailExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    protected $credit;

    public function __construct(Credit $credit)
    {
        $this->credit = $credit;
    }

    public function collection()
    {
        // Combine schedule (installments) and actual payments into one collection
        // We will mark the type in the mapping
        
        $installments = $this->credit->payments()->where('type', 'installment')->orderBy('numero_echeance')->get();
        // We can check payments too, but maybe separate sheets is better?
        // Let's do a single sheet with Schedule primarily, as that is what clients track.
        
        return $installments;
    }

    public function headings(): array
    {
        return [
            ['RAPPORT DE CRÉDIT - ' . $this->credit->credit_number],
            ['Client: ' . $this->credit->client->full_name],
            ['Montant: ' . number_format($this->credit->amount, 0) . ' XAF', 'Taux: ' . $this->credit->interest_rate . '%', 'Durée: ' . $this->credit->duration_months . ' mois'],
            ['Total à Payer: ' . number_format($this->credit->total_to_repay, 0) . ' XAF', 'Reste: ' . number_format($this->credit->balance_remaining, 0) . ' XAF'],
            [],
            ['N° Échéance', 'Date Prévue', 'Montant Prévu (XAF)', 'Principal (XAF)', 'Intérêts (XAF)', 'Statut', 'Date Paiement Effectif'],
        ];
    }

    public function map($installment): array
    {
        // Find if this installment has a related payment info or just status
        // Simply return installment data
        return [
            $installment->numero_echeance,
            $installment->date_echeance->format('d/m/Y'),
            $installment->amount, // Montant prévu
            $installment->principal_amount,
            $installment->interest_amount,
            $this->formatStatus($installment->status),
            // We don't have exact payment date link 1:1 easily here without relations logic, 
            // but status is good enough for schedule export.
            '', 
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['bold' => true]],
            6 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2563EB']]],
        ];
    }

    public function title(): string
    {
        return 'Échéancier ' . $this->credit->credit_number;
    }

    private function formatStatus($status)
    {
        return match ($status) {
            'paid' => 'Payé',
            'partially_paid' => 'Partiellement Payé',
            'pending' => 'En attente',
            'overdue' => 'En retard',
            default => ucfirst($status),
        };
    }
}

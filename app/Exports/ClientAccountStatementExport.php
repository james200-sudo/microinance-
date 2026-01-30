<?php

namespace App\Exports;

use App\Models\Account;
use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientAccountStatementExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $account;
    protected $from;
    protected $to;

    public function __construct(Account $account, $from = null, $to = null)
    {
        $this->account = $account;
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        $query = $this->account->transactions()->latest();

        if ($this->from) {
            $query->whereDate('created_at', '>=', $this->from);
        }

        if ($this->to) {
            $query->whereDate('created_at', '<=', $this->to);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Date Transaction',
            'Référence',
            'Type Opération',
            'Description',
            'Débit (XAF)',
            'Crédit (XAF)',
            'Solde Après (XAF)',
        ];
    }

    public function map($transaction): array
    {
        $type = $this->formatType($transaction->type ?? $transaction->transaction_type);
        $amount = $transaction->amount ?? $transaction->montant;
        
        $debit = '';
        $credit = '';

        if (in_array($transaction->type, ['withdrawal', 'transfer_out', 'payment'])) {
            $debit = $amount;
        } else {
            $credit = $amount;
        }

        return [
            $transaction->created_at->format('d/m/Y H:i'),
            $transaction->reference_number ?? $transaction->transaction_number ?? '-',
            $type,
            $transaction->description,
            $debit,
            $credit,
            $transaction->balance_after,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E293B']]],
        ];
    }

    private function formatType($type)
    {
        return match ($type) {
            'deposit' => 'Dépôt',
            'withdrawal' => 'Retrait',
            'transfer' => 'Virement',
            'transfer_in' => 'Virement Reçu',
            'transfer_out' => 'Virement Émis',
            'payment' => 'Paiement Crédit',
            'fee' => 'Frais',
            default => ucfirst($type),
        };
    }
}

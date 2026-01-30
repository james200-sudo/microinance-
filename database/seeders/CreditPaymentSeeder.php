<?php

namespace Database\Seeders;

use App\Models\Credit;
use App\Models\CreditPayment;
use App\Models\Transaction;
use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Seeder;

class CreditPaymentSeeder extends Seeder
{
    public function run(): void
    {
        // Récupère les crédits approuvés qui ont un échancier
        $credits = Credit::whereIn('status', ['approved', 'disbursed', 'active', 'completed', 'defaulted'])
            ->whereNotNull('total_to_repay')
            ->whereNotNull('monthly_payment')
            ->get();

        $cashiers = User::role('caissier')->get();
        
        if ($credits->isEmpty()) {
            $this->command->warn('Pas de crédits approuvés pour créer des échéanciers');
            return;
        }

        if ($cashiers->isEmpty()) {
            $this->command->warn('Pas de caissiers pour enregistrer les paiements');
            return;
        }

        $installmentCount = 0;
        $paymentCount = 0;

        foreach ($credits as $credit) {
            // STEP 1: Create installment schedule
            $this->createSchedule($credit);
            $installmentCount += $credit->duration_months;

            // STEP 2: Create actual payment records for credits with amount_paid > 0
            if ($credit->amount_paid > 0) {
                $paymentsCreated = $this->createPayments($credit, $cashiers);
                $paymentCount += $paymentsCreated;
            }
        }

        $this->command->info("✓ {$installmentCount} échéances créées");
        $this->command->info("✓ {$paymentCount} paiements réels enregistrés");
    }

    /**
     * Create installment schedule for a credit
     */
    private function createSchedule(Credit $credit): void
    {
        $monthlyPayment = $credit->monthly_payment;
        $totalToRepay = $credit->total_to_repay;
        $durationMonths = $credit->duration_months;
        
        // Start from first payment date or one month after disbursement
        $currentDate = $credit->first_payment_date 
            ? $credit->first_payment_date->copy() 
            : ($credit->disbursement_date ? $credit->disbursement_date->copy()->addMonth() : now()->addMonth());

        $remainingAmount = $totalToRepay;

        for ($i = 1; $i <= $durationMonths; $i++) {
            // Last installment might be different to handle rounding
            $installmentAmount = ($i == $durationMonths) 
                ? $remainingAmount 
                : $monthlyPayment;

            // Simple interest calculation (principal portion)
            $interestPortion = ($installmentAmount * $credit->interest_rate) / (100 + $credit->interest_rate);
            $principalPortion = $installmentAmount - $interestPortion;

            CreditPayment::create([
                'credit_id' => $credit->id,
                'type' => 'installment',
                'numero_echeance' => $i,
                'date_echeance' => $currentDate->toDateString(),
                'amount' => $installmentAmount,
                'principal_amount' => $principalPortion,
                'interest_amount' => $interestPortion,
                'status' => 'pending', // Will be updated when payments are recorded
                'transaction_id' => null, // Installments don't have transactions
                'payment_method' => null,
                'payment_date' => null,
                'late_days' => 0,
                'penalty_amount' => 0,
                'performed_by' => $credit->requested_by,
                'notes' => "Échéance #{$i}/{$durationMonths}",
                'created_at' => $credit->created_at,
                'updated_at' => $credit->created_at,
            ]);

            $remainingAmount -= $installmentAmount;
            $currentDate->addMonth();
        }
    }

    /**
     * Create actual payment records for a credit
     */
    private function createPayments(Credit $credit, $cashiers): int
    {
        $paymentMethods = ['cash', 'orange_money', 'mtn_momo', 'virement'];
        
        // Get installments for this credit
        $installments = $credit->payments()
            ->where('type', 'installment')
            ->orderBy('numero_echeance')
            ->get();

        if ($installments->isEmpty()) {
            return 0;
        }

        // Calculate how many payments to create based on amount_paid
        $amountPaid = $credit->amount_paid;
        $totalPaidSoFar = 0;
        $paymentsCreated = 0;

        foreach ($installments as $installment) {
            if ($totalPaidSoFar >= $amountPaid) {
                break;
            }

            // Determine payment amount (might be partial for last payment)
            $paymentAmount = min(
                $installment->amount,
                $amountPaid - $totalPaidSoFar
            );

            // Simulate random delays (30% chance of late payment)
            $lateDays = 0;
            $penaltyAmount = 0;
            
            if (rand(1, 100) <= 30) {
                $lateDays = rand(1, 45);
                // Penalty: 1% per 10 days of delay
                $penaltyAmount = ($paymentAmount * $lateDays * 0.001);
            }

            // Payment date is due date + delay
            $paymentDate = $installment->date_echeance->copy()->

addDays($lateDays + rand(0, 3));

            // Get account and calculate balances
            $account = Account::find($credit->account_id);
            $balanceBefore = $account->balance;
            $balanceAfter = $balanceBefore + $paymentAmount;

            // Create transaction for this payment
            $transaction = Transaction::create([
                'transaction_number' => $this->generateTransactionNumber(),
                'transaction_type' => 'remboursement_credit',
                'amount' => $paymentAmount,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'status' => 'completed',
                'description' => "Remboursement crédit {$credit->credit_number} - Échéance #{$installment->numero_echeance}",
                'performed_by' => $cashiers->random()->id,
                'account_id' => $credit->account_id,
                'recipient_account_id' => null,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'created_at' => $paymentDate,
                'updated_at' => $paymentDate,
            ]);

            // Update account balance
            $account->update(['balance' => $balanceAfter]);

            // Create payment record
            CreditPayment::create([
                'credit_id' => $credit->id,
                'type' => 'payment',
                'numero_echeance' => $installment->numero_echeance,
                'transaction_id' => $transaction->id,
                'amount' => $paymentAmount,
                'payment_method' => $transaction->payment_method,
                'payment_date' => $paymentDate->toDateString(),
                'late_days' => $lateDays,
                'penalty_amount' => $penaltyAmount,
                'notes' => $lateDays > 0 
                    ? "Paiement en retard de {$lateDays} jours (Pénalité: " . number_format($penaltyAmount, 0) . " FCFA)" 
                    : "Paiement à temps",
                'performed_by' => $transaction->performed_by,
                'date_echeance' => $installment->date_echeance,
                'principal_amount' => $installment->principal_amount,
                'interest_amount' => $installment->interest_amount,
                'status' => 'paid', // This is a payment record, not an installment
                'created_at' => $paymentDate,
                'updated_at' => $paymentDate,
            ]);

            // Update installment status
            if ($paymentAmount >= $installment->amount) {
                $installment->update(['status' => 'paid']);
            } else {
                $installment->update(['status' => 'partially_paid']);
            }

            $totalPaidSoFar += $paymentAmount;
            $paymentsCreated++;

            $this->command->info(
                "Paiement créé: Crédit {$credit->credit_number} - " .
                "Échéance #{$installment->numero_echeance} - " .
                number_format($paymentAmount, 0) . " FCFA" .
                ($lateDays > 0 ? " (Retard: {$lateDays}j)" : "")
            );
        }

        return $paymentsCreated;
    }

    /**
     * Generate unique transaction number
     */
    private function generateTransactionNumber(): string
    {
        $year = now()->year;
        $sequence = rand(100000, 999999);
        $number = "TXN-{$year}-{$sequence}";
        
        while (Transaction::where('transaction_number', $number)->exists()) {
            $sequence = rand(100000, 999999);
            $number = "TXN-{$year}-{$sequence}";
        }
        
        return $number;
    }
}

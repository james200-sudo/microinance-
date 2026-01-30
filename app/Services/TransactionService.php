<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    /**
     * Effectuer un dépôt sur un compte
     */
    public function depot(
        Account $account, 
        float $amount, 
        string $paymentMethod = 'cash',
        ?string $mobileTransactionId = null,
        ?string $description = null
    ): Transaction
    {
        return DB::transaction(function () use ($account, $amount, $paymentMethod, $mobileTransactionId, $description) {
            $transaction = Transaction::create([
                'transaction_number' => Transaction::generateTransactionNumber(),
                'account_id' => $account->id,
                'transaction_type' => 'depot',
                'amount' => $amount,
                'payment_method' => $paymentMethod,
                'mobile_transaction_id' => $mobileTransactionId,
                'balance_before' => $account->balance,
                'balance_after' => $account->balance + $amount,
                'status' => 'completed',
                'description' => $description,
                'performed_by' => auth()->id(),
            ]);

            $account->increment('balance', $amount);

            return $transaction;
        });
    }
}

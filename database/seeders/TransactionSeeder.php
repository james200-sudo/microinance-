<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all accounts and agents
        $accounts = Account::all();
        $agents = User::where('role', 'agent_credit')->get();

        foreach ($accounts as $account) {
            // Create 5-15 transactions per account
            $transactionCount = random_int(5, 15);

            for ($i = 0; $i < $transactionCount; $i++) {
                $types = ['depot', 'retrait', 'transfert'];
                $type = $types[array_rand($types)];

                $amount = random_int(1000, 500000);
                $newBalance = $account->balance + ($type === 'deposit' ? $amount : -$amount);

                $agent = $agents->random();

                Transaction::create([
                    'account_id' => $account->id,
                    'transaction_type' => $type,
                    'amount' => $amount,
                    'description' => 'Transaction test # ' . ($i + 1) . ' - ' . match ($type) {
                        'depot' => 'Dépôt via ' . ['mobile_money', 'espèces', 'chèque'][rand(0, 2)],
                        'retrait' => 'Retrait via ' . ['mobile_money', 'espèces'][rand(0, 1)],
                        'transfert' => 'Transfert vers compte ' . rand(1000, 9999),
                    },
                    'balance_before' => $account->balance,
                    'balance_after' => $newBalance,
                    'status' => ['completed', 'completed', 'pending'][rand(0, 2)],
                    'performed_by' => $agent->id,
                    'transaction_number' => 'TXN' . date('YmdHis') . str_pad($account->id, 5, '0', STR_PAD_LEFT) . str_pad($i, 3, '0', STR_PAD_LEFT),

                    'created_at' => now()->subDays(random_int(1, 90)),
                    'updated_at' => now()->subDays(random_int(0, 10)),
                ]);

                // Update account balance after transaction
                $account->update(['balance' => $newBalance]);
            }
        }
    }
}

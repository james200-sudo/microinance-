<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Client;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all clients
        $clients = Client::all();

        foreach ($clients as $client) {
            // Each client gets 1-3 accounts
            $accountCount = random_int(1, 3);

            for ($i = 0; $i < $accountCount; $i++) {
                $accountTypes = ['epargne', 'courant'];
                $accountType = $accountTypes[$i % count($accountTypes)];
                $isActive = (rand(0, 10) > 1); // 90% active

                Account::firstOrCreate(
                    [
                        'client_id' => $client->id,
                        'account_type' => $accountType,
                    ],
                    [
                        'balance' => random_int(10000, 5000000),
                        'is_active' => $isActive,
                        'opened_at' => now()->subMonths(random_int(1, 36)),
                        'interest_rate' => $accountType === 'epargne' ? 3.5 : 0,
                        'overdraft_limit' => $accountType === 'courant' ? 500000 : 0,
                    ]
                );
            }
        }
    }
}

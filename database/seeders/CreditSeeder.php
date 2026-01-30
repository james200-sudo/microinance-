<?php

namespace Database\Seeders;

use App\Models\Credit;
use App\Models\Client;
use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Seeder;

class CreditSeeder extends Seeder
{
    public function run(): void
    {
        // Récupère les clients et comptes existants
        $clients = Client::where('is_active', true)->get();
        $accounts = Account::where('is_active', true)->get();
        $creditAgents = User::role('agent_credit')->get();
        $approvers = User::role(['superviseur', 'directeur'])->get();

        if ($clients->isEmpty() || $accounts->isEmpty() || $creditAgents->isEmpty()) {
            $this->command->warn('Pas assez de clients, comptes ou agents pour créer des crédits');
            return;
        }

        $purposes = [
            'Achat de matériel agricole',
            'Financement de petite entreprise',
            'Amélioration du commerce',
            'Achat de stock marchandises',
            'Rénovation locale commerciale',
            'Fonds de roulement',
            'Achat d\'équipements',
            'Expansion de l\'activité',
        ];

        $creditCount = 0;

        foreach ($clients as $client) {
            // Chaque client aura 1-3 crédits
            $numberOfCredits = rand(1, 3);

            for ($i = 0; $i < $numberOfCredits; $i++) {
                $amount = rand(5, 50) * 100000; // 500k à 5M FCFA
                $interestRate = rand(8, 18); // 8% à 18%
                $durationMonths = [6, 12, 18, 24][rand(0, 3)];
                
                // Calcul des montants
                $totalInterest = ($amount * $interestRate * $durationMonths) / (100 * 12);
                $totalToRepay = $amount + $totalInterest;
                $monthlyPayment = $totalToRepay / $durationMonths;

                // Sélectionne un compte aléatoire pour le versement du crédit
                $account = $accounts->random();

                // Agents de crédit et approbateurs
                $requestedBy = $creditAgents->random();
                $approvedBy = $approvers->isNotEmpty() ? $approvers->random() : null;

                // Dates
                $createdAt = now()->subDays(rand(1, 90));
                $disbursementDate = $createdAt->copy()->addDays(rand(1, 7));
                $firstPaymentDate = $disbursementDate->copy()->addMonths(1);
                $lastPaymentDate = $firstPaymentDate->copy()->addMonths($durationMonths - 1);

                // Statuts possibles avec probabilité
                $statusWeights = [
                    'approved' => 15,
                    'disbursed' => 20,
                    'active' => 50,
                    'completed' => 10,
                    'defaulted' => 5,
                ];

                $status = $this->getRandomStatus($statusWeights);

                // Montant déjà payé selon le statut
                $amountPaid = 0;
                if ($status === 'completed') {
                    $amountPaid = $totalToRepay;
                } elseif ($status === 'active' || $status === 'defaulted') {
                    // Entre 1 et 80% du montant total payé
                    $amountPaid = rand(1, 80) / 100 * $totalToRepay;
                } elseif ($status === 'disbursed') {
                    $amountPaid = 0;
                }

                $balanceRemaining = $totalToRepay - $amountPaid;

                $credit = Credit::create([
                    'credit_number' => $this->generateCreditNumber(),
                    'client_id' => $client->id,
                    'account_id' => $account->id,
                    'amount' => $amount,
                    'interest_rate' => $interestRate,
                    'duration_months' => $durationMonths,
                    'total_to_repay' => $totalToRepay,
                    'monthly_payment' => $monthlyPayment,
                    'amount_paid' => $amountPaid,
                    'balance_remaining' => $balanceRemaining,
                    'purpose' => $purposes[array_rand($purposes)],
                    'status' => $status,
                    'requested_by' => $requestedBy->id,
                    'approved_by' => $approvedBy ? $approvedBy->id : null,
                    'disbursement_date' => ($status !== 'pending' && $status !== 'approved' && $status !== 'rejected') ? $disbursementDate : null,
                    'first_payment_date' => $firstPaymentDate,
                    'last_payment_date' => $lastPaymentDate,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $creditCount++;
                $this->command->info("Crédit créé: {$credit->credit_number} - Client: {$client->first_name} {$client->last_name}");
            }
        }

        $this->command->info("✓ {$creditCount} crédits créés avec succès");
    }

    /**
     * Génère un numéro de crédit unique
     */
    private function generateCreditNumber(): string
    {
        $year = now()->year;
        $sequence = rand(10000, 99999);
        $number = "CRD-{$year}-{$sequence}";
        
        // S'assure que le numéro est unique
        while (Credit::where('credit_number', $number)->exists()) {
            $sequence = rand(10000, 99999);
            $number = "CRD-{$year}-{$sequence}";
        }
        
        return $number;
    }

    /**
     * Retourne un statut aléatoire basé sur les poids
     */
    private function getRandomStatus(array $weights): string
    {
        $statuses = array_keys($weights);
        $totalWeight = array_sum($weights);
        $random = rand(1, $totalWeight);
        
        $cumulative = 0;
        foreach ($statuses as $status) {
            $cumulative += $weights[$status];
            if ($random <= $cumulative) {
                return $status;
            }
        }
        
        return 'active';
    }
}

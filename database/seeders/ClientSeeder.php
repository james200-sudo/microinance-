<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first admin user for created_by
        $admin = User::role('admin')->first();
        if (!$admin) {
            $admin = User::first();
        }

        // Create 5 test clients
        $clients = [
            [
                'first_name' => 'Alice',
                'last_name' => 'Nkomo',
                'cni_number' => 'CNI123456789',
                'phone' => '237670000010',
                'email' => 'client1@microfinance.test',
                'address' => 'Rue 123, Douala',
                'city' => 'Douala',
                'activity_type' => 'commerce',
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Etogo',
                'cni_number' => 'CNI234567890',
                'phone' => '237670000011',
                'email' => 'client2@microfinance.test',
                'address' => 'Rue 456, Yaoundé',
                'city' => 'Yaoundé',
                'activity_type' => 'agriculture',
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Ngong',
                'cni_number' => 'CNI345678901',
                'phone' => '237670000012',
                'email' => 'client3@microfinance.test',
                'address' => 'Rue 789, Buea',
                'city' => 'Buea',
                'activity_type' => 'commerce',
            ],
            [
                'first_name' => 'Raoul',
                'last_name' => 'Sow',
                'cni_number' => 'CNI456789012',
                'phone' => '237670000013',
                'email' => 'client4@microfinance.test',
                'address' => 'Rue 101, Douala',
                'city' => 'Douala',
                'activity_type' => 'autre',
            ],
            [
                'first_name' => 'Francine',
                'last_name' => 'Ayuk',
                'cni_number' => 'CNI567890123',
                'phone' => '237670000014',
                'email' => 'client5@microfinance.test',
                'address' => 'Rue 202, Yaoundé',
                'city' => 'Yaoundé',
                'activity_type' => 'commerce',
            ],
        ];

        foreach ($clients as $key => $clientData) {
            $client = Client::firstOrCreate(
                ['cni_number' => $clientData['cni_number']],
                array_merge($clientData, [
                    'account_number' => 'MF-' . now()->format('Y') . '-' . str_pad($key + 1, 5, '0', STR_PAD_LEFT),
                    'created_by' => $admin->id,
                ])
            );

            // Link existing user (if any) to this client by email
            if (!empty($clientData['email'])) {
                $user = User::where('email', $clientData['email'])->first();
                if ($user) {
                    $user->update([
                        'client_id' => $client->id,
                        'role' => 'client',
                    ]);
                }
            }
        }
    }
}


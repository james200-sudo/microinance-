<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin users
        $admin = User::firstOrCreate(
            ['email' => 'admin@microfinance.test'],
            [
                'name' => 'Administrator',
                'phone' => '237670000001',
                'role' => 'admin',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $admin->assignRole('admin');

        $directeur = User::firstOrCreate(
            ['email' => 'directeur@microfinance.test'],
            [
                'name' => 'Director General',
                'phone' => '237670000002',
                'role' => 'directeur',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $directeur->assignRole('directeur');

        // Supervisors
        $sup1 = User::firstOrCreate(
            ['email' => 'supervisor1@microfinance.test'],
            [
                'name' => 'Supervisor Douala',
                'phone' => '237670000003',
                'role' => 'superviseur',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $sup1->assignRole('superviseur');

        $sup2 = User::firstOrCreate(
            ['email' => 'supervisor2@microfinance.test'],
            [
                'name' => 'Supervisor Yaoundé',
                'phone' => '237670000004',
                'role' => 'superviseur',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $sup2->assignRole('superviseur');

        // Agents
        $agent1 = User::firstOrCreate(
            ['email' => 'agent1@microfinance.test'],
            [
                'name' => 'Agent Jean Dupont',
                'phone' => '237670000005',
                'role' => 'agent_credit',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $agent1->assignRole('agent_credit');

        $agent2 = User::firstOrCreate(
            ['email' => 'agent2@microfinance.test'],
            [
                'name' => 'Agent Marie Martin',
                'phone' => '237670000006',
                'role' => 'agent_credit',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $agent2->assignRole('agent_credit');

        $agent3 = User::firstOrCreate(
            ['email' => 'agent3@microfinance.test'],
            [
                'name' => 'Agent Pierre Bernard',
                'phone' => '237670000007',
                'role' => 'agent_credit',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $agent3->assignRole('agent_credit');

        // Cashiers
        $cais1 = User::firstOrCreate(
            ['email' => 'caissier1@microfinance.test'],
            [
                'name' => 'Caissier Paul Kenfack',
                'phone' => '237670000008',
                'role' => 'caissier',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $cais1->assignRole('caissier');

        $cais2 = User::firstOrCreate(
            ['email' => 'caissier2@microfinance.test'],
            [
                'name' => 'Caissier Antoinette Mvondo',
                'phone' => '237670000009',
                'role' => 'caissier',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $cais2->assignRole('caissier');

        // Test clients
        $cl1 = User::firstOrCreate(
            ['email' => 'client1@microfinance.test'],
            [
                'name' => 'Client Alice Nkomo',
                'phone' => '237670000010',
                'role' => 'client',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $cl1->assignRole('client');

        $cl2 = User::firstOrCreate(
            ['email' => 'client2@microfinance.test'],
            [
                'name' => 'Client David Etogo',
                'phone' => '237670000011',
                'role' => 'client',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $cl2->assignRole('client');

        $cl3 = User::firstOrCreate(
            ['email' => 'client3@microfinance.test'],
            [
                'name' => 'Client Sarah Ngong',
                'phone' => '237670000012',
                'role' => 'client',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $cl3->assignRole('client');

        $cl4 = User::firstOrCreate(
            ['email' => 'client4@microfinance.test'],
            [
                'name' => 'Client Raoul Sow',
                'phone' => '237670000013',
                'role' => 'client',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $cl4->assignRole('client');

        $cl5 = User::firstOrCreate(
            ['email' => 'client5@microfinance.test'],
            [
                'name' => 'Client Francine Ayuk',
                'phone' => '237670000014',
                'role' => 'client',
                'is_active' => true,
                'password' => bcrypt('password123'),
            ]
        );
        $cl5->assignRole('client');
    }
}


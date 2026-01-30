<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call seeders in order
        $this->call([
            RoleAndPermissionSeeder::class,
            UserSeeder::class,      // Creates all users (admin, staff, and clients)
            ClientSeeder::class,    // Creates client records and links to existing client users via email
            AccountSeeder::class,
            TransactionSeeder::class,
            CreditSeeder::class,
            CreditPaymentSeeder::class,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // User management
            'users.view', 'users.create', 'users.edit', 'users.delete',
            // Role management
            'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
            // Client management
            'clients.view', 'clients.create', 'clients.edit', 'clients.delete',
            // Account management
            'accounts.view', 'accounts.create', 'accounts.edit', 'accounts.delete',
            // Transaction management
            'transactions.view', 'transactions.create', 'transactions.delete',
            // Credit management
            'credits.view', 'credits.create', 'credits.edit', 'credits.delete', 'credits.approve',
            // reports
            'reports.view',
            // Special
            'access_admin_panel',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles and Assign Permissions
        
        // Admin: Full access
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Directeur: Full access
        $directeurRole = Role::firstOrCreate(['name' => 'directeur']);
        $directeurRole->givePermissionTo(Permission::all());

        // Superviseur: View access + reports
        $superviseurRole = Role::firstOrCreate(['name' => 'superviseur']);
        $superviseurRole->givePermissionTo([
            'users.view',
            'clients.view',
            'accounts.view',
            'transactions.view',
            'credits.view',
            'reports.view',
            'access_admin_panel'
        ]);

        // Agent Crédit: Credit management
        $agentRole = Role::firstOrCreate(['name' => 'agent_credit']);
        $agentRole->givePermissionTo([
            'clients.view',
            'credits.view',
            'credits.create',
            'credits.edit',
            'access_admin_panel'
        ]);

        // Caissier: Transaction management
        $caissierRole = Role::firstOrCreate(['name' => 'caissier']);
        $caissierRole->givePermissionTo([
            'clients.view',
            'accounts.view',
            'transactions.view',
            'transactions.create',
            'access_admin_panel'
        ]);

        // Client
        $clientRole = Role::firstOrCreate(['name' => 'client']);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = [
            'view alerts',
            'manage alerts',
            'view tickets',
            'create tickets',
            'manage tickets',
            'close tickets',
            'view dashboard',
            'manage users',
            'manage settings',
            'view reports',
            'export reports',
            'view audit logs'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Roles
        $roleL1 = Role::firstOrCreate(['name' => 'L1_ANALYST', 'guard_name' => 'web']);
        $roleL1->givePermissionTo(['view alerts', 'create tickets', 'view tickets', 'view dashboard']);

        $roleL2 = Role::firstOrCreate(['name' => 'L2_ANALYST', 'guard_name' => 'web']);
        $roleL2->givePermissionTo(['view alerts', 'create tickets', 'manage tickets', 'view tickets', 'view dashboard', 'view reports']);

        $roleL3 = Role::firstOrCreate(['name' => 'L3_ANALYST', 'guard_name' => 'web']);
        $roleL3->givePermissionTo(['view alerts', 'create tickets', 'manage tickets', 'close tickets', 'view tickets', 'view dashboard', 'view reports', 'export reports']);

        $roleManager = Role::firstOrCreate(['name' => 'MANAGER', 'guard_name' => 'web']);
        $roleManager->givePermissionTo(Permission::all());

        $roleAdmin = Role::firstOrCreate(['name' => 'SOC_ADMIN', 'guard_name' => 'web']);
        $roleAdmin->givePermissionTo(Permission::all());
    }
}

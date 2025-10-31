<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        $roleSuperAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $roleKasir = Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);

        // Create Permissions
        $entities = [
            'categories' => 'web',
            'products' => 'web',
            'transactions' => 'web',
            'users' => 'web',
            'settings' => 'web',
            'roles' => 'web',
            'permissions' => 'web',
            'reports' => 'web',
        ];
        $actions = ['index', 'create', 'edit', 'delete', 'void'];

        foreach ($entities as $entity => $guard) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$entity} {$action}",
                    'guard_name' => $guard
                ]);
            }
        }

        // Additional specific permissions
        Permission::firstOrCreate(['name' => 'cashier access', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'reports view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'reports export', 'guard_name' => 'web']);

        $allPermissions = Permission::all();

        // Admin Permissions (full access kecuali void transaction)
        $adminPermissions = $allPermissions->filter(function ($permission) {
            return !str_contains($permission->name, 'void');
        });

        // Kasir Permissions (akses kasir dan view transactions)
        $kasirPermissions = [
            'cashier access',
            'transactions index',
            'reports view',
            'products index',
        ];

        // Assign Permissions to Roles
        $roleSuperAdmin->syncPermissions($allPermissions);
        $roleAdmin->syncPermissions($adminPermissions);
        $roleKasir->syncPermissions($kasirPermissions);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Skip if roles already exist
        // Check removed to allow idempotent updates
        // if (Role::count() > 0) { ... }
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        $permissions = [
            'view-leads', 'create-leads', 'edit-leads', 'delete-leads', 'assign-leads',
            'view-campaigns', 'create-campaigns', 'edit-campaigns', 'delete-campaigns', 'assign-campaigns',
            'manage-roles', 'manage-users', 'view-users', 'manage-api-keys', 'view-dashboard',
        ];
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
        
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->syncPermissions(Permission::all());
        
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->syncPermissions([
            'view-leads', 'create-leads', 'edit-leads', 'delete-leads', 'assign-leads',
            'view-campaigns', 'create-campaigns', 'edit-campaigns', 'delete-campaigns', 'assign-campaigns',
            'view-users', 'manage-users', 'manage-roles', 'manage-api-keys', 'view-dashboard'
        ]);
        
        $manager = Role::firstOrCreate(['name' => 'Sales Manager']);
        $manager->syncPermissions([
            'view-leads', 'create-leads', 'edit-leads', 'assign-leads',
            'view-campaigns', 'view-dashboard'
        ]);
        
        $salesRep = Role::firstOrCreate(['name' => 'Sales Rep']);
        $salesRep->syncPermissions([
            'view-leads', 'create-leads',
            'view-campaigns', 'view-dashboard'
        ]);
        
        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );
        $superAdminUser->assignRole('Super Admin');
        
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );
        $adminUser->assignRole('Admin');
        
        $managerUser = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Sales Manager',
                'password' => Hash::make('password'),
            ]
        );
        $managerUser->assignRole('Sales Manager');
        
        $salesUser = User::firstOrCreate(
            ['email' => 'sales@example.com'],
            [
                'name' => 'Sales Rep',
                'password' => Hash::make('password'),
            ]
        );
        $salesUser->assignRole('Sales Rep');
    }
}

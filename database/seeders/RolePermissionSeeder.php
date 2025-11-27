<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Project permissions
            'view projects',
            'create projects',
            'edit projects',
            'delete projects',
            
            // Task permissions
            'view tasks',
            'create tasks',
            'edit tasks',
            'delete tasks',
            'assign tasks',
            
            // User management permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage roles',
            'manage_team',
            'manage_permissions',
            'view_all_profiles',
            'edit_all_profiles',
            
            // Time tracking permissions
            'view time logs',
            'create time logs',
            'edit time logs',
            'delete time logs',
            
            // Report permissions
            'view reports',
            'export reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // Admin role - full access
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Project Manager role
        $pmRole = Role::create(['name' => 'project_manager']);
        $pmRole->givePermissionTo([
            'view projects',
            'create projects',
            'edit projects',
            'view tasks',
            'create tasks',
            'edit tasks',
            'assign tasks',
            'view users',
            'view_all_profiles',
            'view time logs',
            'view reports',
            'export reports',
        ]);

        // Developer role
        $devRole = Role::create(['name' => 'developer']);
        $devRole->givePermissionTo([
            'view projects',
            'view tasks',
            'create tasks',
            'edit tasks',
            'view users',
            'create time logs',
            'edit time logs',
            'view time logs',
        ]);

        // QA role
        $qaRole = Role::create(['name' => 'qa']);
        $qaRole->givePermissionTo([
            'view projects',
            'view tasks',
            'create tasks',
            'edit tasks',
            'view users',
            'create time logs',
            'edit time logs',
            'view time logs',
        ]);
    }
}
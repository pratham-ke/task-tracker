<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UpdatePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create new permissions
        $newPermissions = [
            'manage_team',
            'manage_permissions',
            'view_all_profiles',
            'edit_all_profiles',
        ];

        foreach ($newPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign new permissions to admin role
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($newPermissions);
        }

        // Assign view_all_profiles to project_manager role
        $pmRole = Role::where('name', 'project_manager')->first();
        if ($pmRole) {
            $pmRole->givePermissionTo('view_all_profiles');
        }

        $this->command->info('New permissions created and assigned successfully.');
    }
}

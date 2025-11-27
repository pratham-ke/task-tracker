<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles and permissions
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'developer']);
        Permission::create(['name' => 'manage_team']);
        Permission::create(['name' => 'manage_permissions']);
    }

    public function test_admin_can_access_admin_settings()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.settings'));

        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_admin_settings()
    {
        $user = User::factory()->create();
        $user->assignRole('developer');

        $response = $this->actingAs($user)->get(route('admin.settings'));

        $response->assertStatus(403);
    }

    public function test_admin_can_create_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'role' => 'developer',
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
        ]);
    }

    public function test_admin_can_update_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'role' => 'developer',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_admin_can_delete_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $user));

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    public function test_admin_can_assign_permission_to_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $admin->givePermissionTo('manage_permissions');
        
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'test_permission']);

        $response = $this->actingAs($admin)->post(route('admin.permissions.assign'), [
            'user_id' => $user->id,
            'permission' => 'test_permission',
        ]);

        $response->assertRedirect();
        $this->assertTrue($user->fresh()->hasPermissionTo('test_permission'));
    }

    public function test_admin_can_revoke_permission_from_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $admin->givePermissionTo('manage_permissions');
        
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'test_permission']);
        $user->givePermissionTo('test_permission');

        $response = $this->actingAs($admin)->post(route('admin.permissions.revoke'), [
            'user_id' => $user->id,
            'permission' => 'test_permission',
        ]);

        $response->assertRedirect();
        $this->assertFalse($user->fresh()->hasPermissionTo('test_permission'));
    }

    public function test_permission_changes_are_logged()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $admin->givePermissionTo('manage_permissions');
        
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'test_permission']);

        $this->actingAs($admin)->post(route('admin.permissions.assign'), [
            'user_id' => $user->id,
            'permission' => 'test_permission',
        ]);

        $this->assertDatabaseHas('permission_audits', [
            'user_id' => $user->id,
            'changed_by' => $admin->id,
            'action' => 'permission_granted',
            'role_or_permission' => 'test_permission',
        ]);
    }
}

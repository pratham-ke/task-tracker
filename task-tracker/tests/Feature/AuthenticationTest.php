<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'project_manager']);
        Role::create(['name' => 'developer']);
        Role::create(['name' => 'qa']);
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('developer');

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_authenticated_users_can_access_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('developer');

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_unauthenticated_users_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_role_has_full_access(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Test admin can access projects
        $response = $this->actingAs($admin)->get('/projects');
        $response->assertStatus(200);

        // Test admin can access team management
        $response = $this->actingAs($admin)->get('/team');
        $response->assertStatus(200);

        // Test admin can access reports
        $response = $this->actingAs($admin)->get('/reports');
        $response->assertStatus(200);
    }

    public function test_developer_role_has_limited_access(): void
    {
        $developer = User::factory()->create();
        $developer->assignRole('developer');

        // Test developer can access dashboard
        $response = $this->actingAs($developer)->get('/dashboard');
        $response->assertStatus(200);

        // Test developer can access tasks
        $response = $this->actingAs($developer)->get('/tasks');
        $response->assertStatus(200);

        // Test developer can access time tracker
        $response = $this->actingAs($developer)->get('/time-tracker');
        $response->assertStatus(200);
    }
}
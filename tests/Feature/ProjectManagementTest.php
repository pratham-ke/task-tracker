<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class ProjectManagementTest extends TestCase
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

    public function test_admin_can_create_project(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post('/projects', [
            'name' => 'Test Project',
            'description' => 'A test project description',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'status' => 'active',
            'color' => '#3B82F6',
            'users' => [$admin->id],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', [
            'name' => 'Test Project',
            'status' => 'active',
        ]);
    }

    public function test_project_manager_can_create_project(): void
    {
        $pm = User::factory()->create();
        $pm->assignRole('project_manager');

        $response = $this->actingAs($pm)->post('/projects', [
            'name' => 'PM Test Project',
            'description' => 'A project manager test project',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'status' => 'active',
            'color' => '#10B981',
            'users' => [$pm->id],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', [
            'name' => 'PM Test Project',
            'created_by' => $pm->id,
        ]);
    }

    public function test_developer_cannot_create_project(): void
    {
        $developer = User::factory()->create();
        $developer->assignRole('developer');

        $response = $this->actingAs($developer)->get('/projects/create');
        $response->assertStatus(403);
    }

    public function test_project_shows_correct_completion_percentage(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $project = Project::factory()->create([
            'created_by' => $admin->id,
        ]);

        // Create tasks for the project
        $project->tasks()->create([
            'title' => 'Task 1',
            'status' => 'done',
            'created_by' => $admin->id,
        ]);

        $project->tasks()->create([
            'title' => 'Task 2',
            'status' => 'in_progress',
            'created_by' => $admin->id,
        ]);

        $project->refresh();
        
        // Should be 50% complete (1 out of 2 tasks done)
        $this->assertEquals(50, $project->completion_percentage);
    }

    public function test_user_can_only_see_assigned_projects(): void
    {
        $user1 = User::factory()->create();
        $user1->assignRole('developer');
        
        $user2 = User::factory()->create();
        $user2->assignRole('developer');

        $project1 = Project::factory()->create(['created_by' => $user1->id]);
        $project1->users()->attach($user1->id);

        $project2 = Project::factory()->create(['created_by' => $user2->id]);
        $project2->users()->attach($user2->id);

        $response = $this->actingAs($user1)->get('/projects');
        $response->assertStatus(200);
        
        // User1 should only see project1
        $response->assertSee($project1->name);
        $response->assertDontSee($project2->name);
    }

    public function test_project_validation_requires_name(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post('/projects', [
            'description' => 'A project without name',
            'start_date' => now()->format('Y-m-d'),
            'status' => 'active',
            'color' => '#3B82F6',
        ]);

        $response->assertSessionHasErrors(['name']);
    }

    public function test_project_end_date_must_be_after_start_date(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post('/projects', [
            'name' => 'Invalid Date Project',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->subDay()->format('Y-m-d'), // End date before start date
            'status' => 'active',
            'color' => '#3B82F6',
        ]);

        $response->assertSessionHasErrors(['end_date']);
    }
}
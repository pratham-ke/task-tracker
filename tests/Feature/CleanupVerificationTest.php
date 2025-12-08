<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\TimeLog;
use App\Services\TaskService;
use App\Services\TimeLogService;
use App\Services\ProjectService;
use App\Helpers\TimeHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CleanupVerificationTest extends TestCase
{
    /**
     * Test that all models are working correctly.
     */
    public function test_models_are_accessible(): void
    {
        $this->assertTrue(class_exists(User::class));
        $this->assertTrue(class_exists(Project::class));
        $this->assertTrue(class_exists(Task::class));
        $this->assertTrue(class_exists(TimeLog::class));
    }

    /**
     * Test that all services are accessible.
     */
    public function test_services_are_accessible(): void
    {
        $this->assertTrue(class_exists(TaskService::class));
        $this->assertTrue(class_exists(TimeLogService::class));
        $this->assertTrue(class_exists(ProjectService::class));
    }

    /**
     * Test that helpers are accessible.
     */
    public function test_helpers_are_accessible(): void
    {
        $this->assertTrue(class_exists(TimeHelper::class));
        
        // Test helper methods
        $this->assertEquals('2h 5m', TimeHelper::formatMinutes(125));
        $this->assertEquals('45m', TimeHelper::formatMinutes(45));
        $this->assertEquals(150, TimeHelper::hoursToMinutes(2.5));
        $this->assertEquals(2.5, TimeHelper::minutesToHours(150));
    }

    /**
     * Test that Task model doesn't have removed fields in fillable.
     */
    public function test_task_model_fillable_cleaned(): void
    {
        $task = new Task();
        $fillable = $task->getFillable();
        
        // Ensure 'order' is not in fillable
        $this->assertNotContains('order', $fillable);
        
        // Ensure essential fields are still there
        $this->assertContains('title', $fillable);
        $this->assertContains('status', $fillable);
        $this->assertContains('priority', $fillable);
    }

    /**
     * Test that all routes are registered.
     */
    public function test_routes_are_registered(): void
    {
        $routes = [
            'tasks.index',
            'tasks.create',
            'tasks.store',
            'tasks.show',
            'tasks.edit',
            'tasks.update',
            'tasks.destroy',
            'tasks.kanban',
            'time-logs.index',
            'projects.index',
        ];

        foreach ($routes as $routeName) {
            $this->assertTrue(
                \Illuminate\Support\Facades\Route::has($routeName),
                "Route {$routeName} is not registered"
            );
        }
    }
}

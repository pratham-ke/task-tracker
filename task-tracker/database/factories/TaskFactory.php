<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'priority' => fake()->randomElement(['low', 'medium', 'major', 'critical']),
            'status' => fake()->randomElement(['backlog', 'in_progress', 'review', 'done']),
            'estimated_time' => fake()->numberBetween(30, 480), // 30 minutes to 8 hours
            'actual_time' => fake()->numberBetween(0, 300),
            'due_date' => fake()->optional()->dateTimeBetween('now', '+1 month'),
            'project_id' => Project::factory(),
            'assigned_to' => User::factory(),
            'created_by' => User::factory(),
            'order' => fake()->numberBetween(0, 100),
        ];
    }

    /**
     * Indicate that the task is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'done',
            'actual_time' => fake()->numberBetween(30, 600),
        ]);
    }

    /**
     * Indicate that the task is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
            'actual_time' => fake()->numberBetween(0, 200),
        ]);
    }

    /**
     * Indicate that the task has high priority.
     */
    public function critical(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 'critical',
        ]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\TaskComment;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = Project::all();
        $users = User::all();

        $taskTemplates = [
            [
                'title' => 'Setup project structure',
                'description' => 'Initialize the project with proper folder structure and dependencies',
                'priority' => 'major',
                'status' => 'done',
                'estimated_time' => 240, // 4 hours
            ],
            [
                'title' => 'Design database schema',
                'description' => 'Create comprehensive database schema for the application',
                'priority' => 'major',
                'status' => 'done',
                'estimated_time' => 480, // 8 hours
            ],
            [
                'title' => 'Implement user authentication',
                'description' => 'Setup user registration, login, and password reset functionality',
                'priority' => 'critical',
                'status' => 'in_progress',
                'estimated_time' => 360, // 6 hours
            ],
            [
                'title' => 'Create API endpoints',
                'description' => 'Develop RESTful API endpoints for core functionality',
                'priority' => 'major',
                'status' => 'in_progress',
                'estimated_time' => 720, // 12 hours
            ],
            [
                'title' => 'Frontend component development',
                'description' => 'Build reusable React components for the user interface',
                'priority' => 'medium',
                'status' => 'backlog',
                'estimated_time' => 600, // 10 hours
            ],
            [
                'title' => 'Write unit tests',
                'description' => 'Create comprehensive unit tests for all modules',
                'priority' => 'medium',
                'status' => 'backlog',
                'estimated_time' => 480, // 8 hours
            ],
            [
                'title' => 'Integration testing',
                'description' => 'Perform integration testing between frontend and backend',
                'priority' => 'major',
                'status' => 'review',
                'estimated_time' => 360, // 6 hours
            ],
            [
                'title' => 'Performance optimization',
                'description' => 'Optimize application performance and loading times',
                'priority' => 'medium',
                'status' => 'backlog',
                'estimated_time' => 240, // 4 hours
            ],
            [
                'title' => 'Security audit',
                'description' => 'Conduct security audit and fix vulnerabilities',
                'priority' => 'critical',
                'status' => 'backlog',
                'estimated_time' => 480, // 8 hours
            ],
            [
                'title' => 'Documentation',
                'description' => 'Write comprehensive documentation for the project',
                'priority' => 'low',
                'status' => 'backlog',
                'estimated_time' => 360, // 6 hours
            ],
        ];

        foreach ($projects as $project) {
            // Create 5-8 tasks per project
            $numTasks = rand(5, 8);
            $selectedTasks = collect($taskTemplates)->random($numTasks);
            
            foreach ($selectedTasks as $index => $taskData) {
                $assignedUser = $project->users->random();
                $creator = $project->users->where('id', $project->created_by)->first() 
                    ?? $project->users->first();

                $task = Task::create([
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'priority' => $taskData['priority'],
                    'status' => $taskData['status'],
                    'estimated_time' => $taskData['estimated_time'],
                    'actual_time' => $taskData['status'] === 'done' ? rand(200, $taskData['estimated_time'] + 100) : rand(0, 100),
                    'due_date' => rand(0, 1) ? now()->addDays(rand(1, 30)) : null,
                    'project_id' => $project->id,
                    'assigned_to' => $assignedUser->id,
                    'created_by' => $creator->id,
                    'order' => $index,
                ]);

                // Add some comments to tasks
                if (rand(0, 1)) {
                    $commenters = $project->users->random(rand(1, 3));
                    foreach ($commenters as $commenter) {
                        TaskComment::create([
                            'task_id' => $task->id,
                            'user_id' => $commenter->id,
                            'comment' => $this->getRandomComment(),
                        ]);
                    }
                }
            }
        }
    }

    private function getRandomComment(): string
    {
        $comments = [
            'Great progress on this task!',
            'I think we need to review the requirements again.',
            'This is looking good, just need to fix a few minor issues.',
            'Can we schedule a meeting to discuss this?',
            'I\'ve completed my part, ready for review.',
            'Found a bug that needs to be addressed.',
            'The implementation looks solid.',
            'We might need more time for testing.',
            'Documentation has been updated.',
            'Ready for deployment.',
        ];

        return $comments[array_rand($comments)];
    }
}
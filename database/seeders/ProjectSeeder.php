<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $pm = User::where('email', 'pm@local.test')->first();
        $developers = User::role('developer')->get();
        $qaUsers = User::role('qa')->get();

        $projects = [
            [
                'name' => 'E-commerce Platform',
                'description' => 'Building a modern e-commerce platform with React and Laravel',
                'start_date' => now()->subDays(30),
                'end_date' => now()->addDays(60),
                'status' => 'active',
                'color' => '#3B82F6',
                'created_by' => $pm->id,
            ],
            [
                'name' => 'Mobile App Development',
                'description' => 'Cross-platform mobile application using React Native',
                'start_date' => now()->subDays(15),
                'end_date' => now()->addDays(45),
                'status' => 'active',
                'color' => '#10B981',
                'created_by' => $pm->id,
            ],
            [
                'name' => 'API Integration Project',
                'description' => 'Integrating third-party APIs for payment and shipping',
                'start_date' => now()->subDays(45),
                'end_date' => now()->subDays(5),
                'status' => 'completed',
                'color' => '#8B5CF6',
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Website Redesign',
                'description' => 'Complete redesign of company website with modern UI/UX',
                'start_date' => now()->addDays(5),
                'end_date' => now()->addDays(90),
                'status' => 'active',
                'color' => '#F59E0B',
                'created_by' => $pm->id,
            ],
            [
                'name' => 'Database Optimization',
                'description' => 'Optimizing database queries and improving performance',
                'start_date' => now()->subDays(10),
                'end_date' => null,
                'status' => 'on_hold',
                'color' => '#EF4444',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($projects as $projectData) {
            $project = Project::create($projectData);

            // Assign team members to projects
            $teamMembers = collect([$admin, $pm])
                ->merge($developers->random(2))
                ->merge($qaUsers->random(1))
                ->unique('id');

            $project->users()->attach($teamMembers->pluck('id'));
        }
    }
}
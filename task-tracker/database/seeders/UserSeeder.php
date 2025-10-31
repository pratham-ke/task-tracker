<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('12345678'),
            'bio' => 'System Administrator',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Create Project Manager
        $pm = User::create([
            'name' => 'John Manager',
            'email' => 'pm@local.test',
            'password' => Hash::make('Manager@1234'),
            'bio' => 'Senior Project Manager',
            'is_active' => true,
        ]);
        $pm->assignRole('project_manager');

        // Create Developers
        $dev1 = User::create([
            'name' => 'Alice Developer',
            'email' => 'dev@local.test',
            'password' => Hash::make('Dev@1234'),
            'bio' => 'Full Stack Developer',
            'is_active' => true,
        ]);
        $dev1->assignRole('developer');

        $dev2 = User::create([
            'name' => 'Bob Developer',
            'email' => 'dev2@local.test',
            'password' => Hash::make('Dev@1234'),
            'bio' => 'Frontend Developer',
            'is_active' => true,
        ]);
        $dev2->assignRole('developer');

        // Create QA user
        $qa = User::create([
            'name' => 'Carol QA',
            'email' => 'qa@local.test',
            'password' => Hash::make('QA@1234'),
            'bio' => 'Quality Assurance Engineer',
            'is_active' => true,
        ]);
        $qa->assignRole('qa');

        // Create additional team members
        $users = [
            [
                'name' => 'David Smith',
                'email' => 'david@local.test',
                'role' => 'developer',
                'bio' => 'Backend Developer',
            ],
            [
                'name' => 'Emma Wilson',
                'email' => 'emma@local.test',
                'role' => 'qa',
                'bio' => 'Senior QA Engineer',
            ],
            [
                'name' => 'Frank Johnson',
                'email' => 'frank@local.test',
                'role' => 'project_manager',
                'bio' => 'Technical Project Manager',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make('Team@1234'),
                'bio' => $userData['bio'],
                'is_active' => true,
            ]);
            $user->assignRole($userData['role']);
        }

        // Output credentials
        $this->command->info('=== USER CREDENTIALS FOR WAMP ===');
        $this->command->info('Admin: admin@example.com / 12345678');
        $this->command->info('PM: pm@local.test / Manager@1234');
        $this->command->info('Developer: dev@local.test / Dev@1234');
        $this->command->info('Developer: dev2@local.test / Dev@1234');
        $this->command->info('QA: qa@local.test / QA@1234');
    }
}
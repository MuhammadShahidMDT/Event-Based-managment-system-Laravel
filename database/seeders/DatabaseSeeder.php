<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Regular Users
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create Sample Tasks
        Task::create([
            'title' => 'Complete Project Documentation',
            'description' => 'Write comprehensive documentation for the project including API endpoints and user guide.',
            'status' => 'pending',
            'due_date' => now()->addDays(7),
            'created_by' => $user1->id,
        ]);

        Task::create([
            'title' => 'Review Code Changes',
            'description' => 'Review all pull requests and provide feedback.',
            'status' => 'in_progress',
            'due_date' => now()->addDays(3),
            'created_by' => $admin->id,
        ]);

        Task::create([
            'title' => 'Setup CI/CD Pipeline',
            'description' => 'Configure continuous integration and deployment pipeline.',
            'status' => 'completed',
            'due_date' => now()->subDays(2),
            'created_by' => $user2->id,
        ]);

        Task::create([
            'title' => 'Database Optimization',
            'description' => 'Optimize database queries and add necessary indexes.',
            'status' => 'pending',
            'due_date' => now()->addDays(14),
            'created_by' => $user1->id,
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin credentials: admin@example.com / password');
        $this->command->info('User credentials: john@example.com / password');
    }
}

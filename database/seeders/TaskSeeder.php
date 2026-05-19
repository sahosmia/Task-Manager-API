<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = User::factory()->create([
            'name'  => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $fixedTasks = [
            [
                'title'       => 'Complete API Architecture Setup',
                'description' => 'Implement Repository Pattern along with custom dynamic response service decorators.',
                'status'      => 'in-progress',
                'priority'    => 'high',
                'due_date'    => now()->addDays(5)->format('Y-m-d'),
            ],
            [
                'title'       => 'Write Unit and Feature Tests',
                'description' => 'Achieve 100% test coverage using standard PHPUnit / Pest assertion handlers.',
                'status'      => 'pending',
                'priority'    => 'medium',
                'due_date'    => now()->addDays(10)->format('Y-m-d'),
            ],
            [
                'title'       => 'Production Code Review Session',
                'description' => 'Audit security boundaries, request scopes validations, and exception renderers tracking loops.',
                'status'      => 'completed',
                'priority'    => 'low',
                'due_date'    => now()->subDays(2)->format('Y-m-d'),
            ]
        ];

        foreach ($fixedTasks as $taskData) {
            $taskData['user_id'] = $adminUser->id;
            Task::create($taskData);
        }

   
        Task::factory()->count(15)->create([
            'user_id' => $adminUser->id
        ]);
    }
}

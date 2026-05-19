<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Task;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;


    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        Sanctum::actingAs($this->user);
    }

    public function test_authenticated_user_can_partially_update_owned_task(): void
    {
        $task = Task::factory()->create([
            'user_id'     => $this->user->id,
            'title'       => 'Production Grade Architecture Setup',
            'description' => 'Reviewing domain level abstraction pipeline wrappers.',
            'status'      => 'pending',
            'priority'    => 'high',
        ]);

        $payload = [
            'status' => 'completed',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $payload);

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Task updated successfully',
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'user_id',
                    'title',
                    'description',
                    'status',
                    'priority',
                    'due_date',
                    'user' => [
                        'id', 'name', 'email'
                    ],
                    'created_at'
                ]
            ])
            ->assertJsonPath('data.status', 'completed')
            ->assertJsonPath('data.title', 'Production Grade Architecture Setup');

        $this->assertDatabaseHas('tasks', [
            'id'     => $task->id,
            'status' => 'completed',
        ]);
    }


    public function test_task_creation_fails_when_required_validation_parameters_are_missing(): void
    {
        $response = $this->postJson('/api/tasks', []);

        $response
            ->assertUnprocessable()
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'title'
                ]
            ])
            ->assertJsonValidationErrors([
                'title' => 'Task title is required.',
            ]);
    }

    public function test_authenticated_user_can_change_task_status(): void
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'status'  => 'pending',
        ]);

        $response = $this->patchJson("/api/tasks/{$task->id}/status", [
            'status' => 'in-progress',
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Task status updated successfully',
            ])
            ->assertJsonPath('data.status', 'in-progress');

        $this->assertDatabaseHas('tasks', [
            'id'     => $task->id,
            'status' => 'in-progress',
        ]);
    }

    public function test_task_status_update_fails_with_invalid_status(): void
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->patchJson("/api/tasks/{$task->id}/status", [
            'status' => 'invalid-status',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'status' => 'Invalid task status selected.',
            ]);
    }
}

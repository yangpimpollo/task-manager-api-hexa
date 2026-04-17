<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use yangpimpollo\Domain\ValueObject\TaskId;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_should_create_task(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'Test Description',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'id',
                    'title',
                    'status',
                    'createdAt',
                ]
            ]);
            
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending'
        ]);
    }

    public function test_should_list_tasks(): void
    {
        // Add some tasks directly to DB or via repo
        $this->postJson('/api/tasks', [
            'title' => 'Task 1',
            'description' => 'Desc 1',
        ]);

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_should_update_task(): void
    {
        $createResponse = $this->postJson('/api/tasks', [
            'title' => 'Old Title',
            'description' => 'Old Desc',
        ]);
        
        $taskId = $createResponse->json('data.id');

        $response = $this->putJson("/api/tasks/{$taskId}", [
            'title' => 'New Title',
            'description' => 'New Desc',
        ]);

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('tasks', [
            'id' => $taskId,
            'title' => 'New Title'
        ]);
    }

    public function test_should_complete_task(): void
    {
        $createResponse = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'Test Description',
        ]);
        
        $taskId = $createResponse->json('data.id');

        $response = $this->patchJson("/api/tasks/{$taskId}/complete");

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('tasks', [
            'id' => $taskId,
            'status' => 'completed'
        ]);
    }

    public function test_should_delete_task(): void
    {
        $createResponse = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'Test Description',
        ]);
        
        $taskId = $createResponse->json('data.id');

        $response = $this->deleteJson("/api/tasks/{$taskId}");

        $response->assertStatus(200);
        
        $this->assertDatabaseMissing('tasks', [
            'id' => $taskId
        ]);
    }

    public function test_should_return_404_for_non_existent_task(): void
    {
        $nonExistentId = TaskId::random()->value;
        $response = $this->getJson("/api/tasks/{$nonExistentId}"); // Oops, there is no GET task by ID route defined in api.php yet?
        
        // Let's check routes
        // Route::get('/hello', GetHelloWorldController::class);
        // Route::post('/tasks', CreateTaskController::class);
        // Route::get('/tasks', ListTasksController::class);
        // Route::delete('/tasks/{id}', DeleteTaskController::class);
        // Route::patch('/tasks/{id}/complete', CompleteTaskController::class);
        // Route::put('/tasks/{id}', UpdateTaskController::class);
        
        // Let's try to update a non-existent task
        $response = $this->putJson("/api/tasks/{$nonExistentId}", [
            'title' => 'New Title',
            'description' => 'New Desc',
        ]);

        $response->assertStatus(404);
    }
}

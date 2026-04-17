<?php

namespace Tests\Unit\Application\UseCases;

use PHPUnit\Framework\TestCase;
use Mockery;
use yangpimpollo\Application\DTOs\UpdateTaskRequest;
use yangpimpollo\Application\UseCases\UpdateTaskUseCase;
use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\ValueObject\TaskId;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use yangpimpollo\Domain\Exception\TaskNotFoundException;

class UpdateTaskUseCaseTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function test_should_update_task_successfully(): void
    {
        $repository = Mockery::mock(TaskRepositoryInterface::class);
        $useCase = new UpdateTaskUseCase($repository);
        
        $taskId = TaskId::random();
        $task = Task::create($taskId, 'Old Title', 'Old Description');
        
        $repository->shouldReceive('findById')
            ->once()
            ->with(Mockery::on(fn($id) => $id->value === $taskId->value))
            ->andReturn($task);
            
        $repository->shouldReceive('save')
            ->once()
            ->with($task);
            
        $request = new UpdateTaskRequest($taskId->value, 'New Title', 'New Description');
        
        $useCase->execute($request);
        
        $this->assertEquals('New Title', $task->title());
        $this->assertEquals('New Description', $task->description());
    }

    public function test_should_throw_exception_when_task_not_found(): void
    {
        $repository = Mockery::mock(TaskRepositoryInterface::class);
        $useCase = new UpdateTaskUseCase($repository);
        
        $taskId = TaskId::random();
        
        $repository->shouldReceive('findById')
            ->once()
            ->andReturn(null);
            
        $this->expectException(TaskNotFoundException::class);
        
        $request = new UpdateTaskRequest($taskId->value, 'New Title', 'New Description');
        $useCase->execute($request);
    }
}

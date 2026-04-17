<?php

namespace Tests\Unit\Application\UseCases;

use PHPUnit\Framework\TestCase;
use Mockery;
use yangpimpollo\Application\UseCases\CompleteTaskUseCase;
use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\ValueObject\TaskId;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use yangpimpollo\Domain\Exception\TaskNotFoundException;

class CompleteTaskUseCaseTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function test_should_complete_task_successfully(): void
    {
        $repository = Mockery::mock(TaskRepositoryInterface::class);
        $useCase = new CompleteTaskUseCase($repository);
        
        $taskId = TaskId::random();
        $task = Task::create($taskId, 'Title', 'Description');
        
        $repository->shouldReceive('findById')
            ->once()
            ->with(Mockery::on(fn($id) => $id->value === $taskId->value))
            ->andReturn($task);
            
        $repository->shouldReceive('save')
            ->once()
            ->with($task);
            
        $useCase->execute($taskId->value);
        
        $this->assertEquals('completed', $task->status());
    }

    public function test_should_throw_exception_when_task_not_found(): void
    {
        $repository = Mockery::mock(TaskRepositoryInterface::class);
        $useCase = new CompleteTaskUseCase($repository);
        
        $taskId = TaskId::random();
        
        $repository->shouldReceive('findById')
            ->once()
            ->andReturn(null);
            
        $this->expectException(TaskNotFoundException::class);
        
        $useCase->execute($taskId->value);
    }
}

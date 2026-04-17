<?php

namespace Tests\Unit\Application\UseCases;

use PHPUnit\Framework\TestCase;
use Mockery;
use yangpimpollo\Application\DTOs\CreateTaskRequest;
use yangpimpollo\Application\UseCases\CreateTaskUseCase;
use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;

class CreateTaskUseCaseTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function test_should_create_task_successfully(): void
    {
        $repository = Mockery::mock(TaskRepositoryInterface::class);
        $useCase = new CreateTaskUseCase($repository);
        
        $request = new CreateTaskRequest('Test Title', 'Test Description');
        
        $repository->shouldReceive('save')
            ->once()
            ->with(Mockery::type(Task::class));
            
        $task = $useCase->execute($request);
        
        $this->assertEquals('Test Title', $task->title());
        $this->assertEquals('Test Description', $task->description());
        $this->assertEquals('pending', $task->status());
    }
}

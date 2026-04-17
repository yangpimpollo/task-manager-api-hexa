<?php

namespace Tests\Unit\Application\UseCases;

use PHPUnit\Framework\TestCase;
use Mockery;
use yangpimpollo\Application\UseCases\DeleteTaskUseCase;
use yangpimpollo\Domain\ValueObject\TaskId;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;

class DeleteTaskUseCaseTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function test_should_delete_task_successfully(): void
    {
        $repository = Mockery::mock(TaskRepositoryInterface::class);
        $useCase = new DeleteTaskUseCase($repository);
        
        $taskId = TaskId::random();
        
        $repository->shouldReceive('delete')
            ->once()
            ->with(Mockery::on(fn($id) => $id->value === $taskId->value));
            
        $useCase->execute($taskId->value);
        
        $this->expectNotToPerformAssertions();
    }
}

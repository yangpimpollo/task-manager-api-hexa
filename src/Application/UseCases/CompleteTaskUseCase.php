<?php

namespace yangpimpollo\Application\UseCases;

use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use yangpimpollo\Domain\ValueObject\TaskId;
use yangpimpollo\Domain\Exception\TaskNotFoundException;

class CompleteTaskUseCase
{
    public function __construct(
        private readonly TaskRepositoryInterface $repository
    ) {}

    public function execute(string $id): void
    {
        $taskId = new TaskId($id);
        $task = $this->repository->findById($taskId);

        if (!$task) {
            throw TaskNotFoundException::fromId($taskId);
        }

        $task->complete();

        $this->repository->save($task);
    }
}

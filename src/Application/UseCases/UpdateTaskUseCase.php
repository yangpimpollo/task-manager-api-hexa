<?php

namespace yangpimpollo\Application\UseCases;

use yangpimpollo\Application\DTOs\UpdateTaskRequest;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use yangpimpollo\Domain\ValueObject\TaskId;
use yangpimpollo\Domain\Exception\TaskNotFoundException;

class UpdateTaskUseCase
{
    public function __construct(
        private readonly TaskRepositoryInterface $repository
    ) {}

    public function execute(UpdateTaskRequest $request): void
    {
        $taskId = new TaskId($request->id);
        $task = $this->repository->findById($taskId);

        if (!$task) {
            throw TaskNotFoundException::fromId($taskId);
        }

        $task->updateTitle($request->title);
        $task->updateDescription($request->description);

        $this->repository->save($task);
    }
}

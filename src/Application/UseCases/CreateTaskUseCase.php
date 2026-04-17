<?php

namespace yangpimpollo\Application\UseCases;

use yangpimpollo\Application\DTOs\CreateTaskRequest;
use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use yangpimpollo\Domain\ValueObject\TaskId;

class CreateTaskUseCase
{
    public function __construct(
        private readonly TaskRepositoryInterface $repository
    ) {}

    public function execute(CreateTaskRequest $request): Task
    {
        $task = Task::create(
            TaskId::random(),
            $request->title,
            $request->description
        );

        $this->repository->save($task);

        return $task;
    }
}

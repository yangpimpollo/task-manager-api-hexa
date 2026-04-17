<?php

namespace yangpimpollo\Domain\Repository;

use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\ValueObject\TaskId;

interface TaskRepositoryInterface
{
    public function save(Task $task): void;
    public function findById(TaskId $id): ?Task;
    public function findAll(): array;
    public function delete(TaskId $id): void;
}

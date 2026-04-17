<?php

namespace yangpimpollo\Application\UseCases;

use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use yangpimpollo\Domain\ValueObject\TaskId;

class DeleteTaskUseCase
{
    public function __construct(
        private readonly TaskRepositoryInterface $repository
    ) {}

    public function execute(string $id): void
    {
        $this->repository->delete(new TaskId($id));
    }
}

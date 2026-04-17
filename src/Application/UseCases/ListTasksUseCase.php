<?php

namespace yangpimpollo\Application\UseCases;

use yangpimpollo\Domain\Repository\TaskRepositoryInterface;

class ListTasksUseCase
{
    public function __construct(
        private readonly TaskRepositoryInterface $repository
    ) {}

    /**
     * @return \yangpimpollo\Domain\Entity\Task[]
     */
    public function execute(): array
    {
        return $this->repository->findAll();
    }
}

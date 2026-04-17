<?php

namespace yangpimpollo\Infrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use yangpimpollo\Application\UseCases\CompleteTaskUseCase;

class CompleteTaskController
{
    public function __construct(
        private readonly CompleteTaskUseCase $useCase
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        $this->useCase->execute($id);

        return new JsonResponse([
            'status' => 'success',
            'message' => 'Task marked as completed'
        ], 200);
    }
}

<?php

namespace yangpimpollo\Infrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use yangpimpollo\Application\UseCases\DeleteTaskUseCase;

class DeleteTaskController
{
    public function __construct(
        private readonly DeleteTaskUseCase $useCase
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        $this->useCase->execute($id);

        return new JsonResponse([
            'status' => 'success',
            'message' => 'Task deleted successfully'
        ], 200);
    }
}

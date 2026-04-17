<?php

namespace yangpimpollo\Infrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use yangpimpollo\Application\DTOs\UpdateTaskRequest;
use yangpimpollo\Application\UseCases\UpdateTaskUseCase;

class UpdateTaskController
{
    public function __construct(
        private readonly UpdateTaskUseCase $useCase
    ) {}

    public function __invoke(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $updateRequest = new UpdateTaskRequest(
            $id,
            $data['title'],
            $data['description']
        );

        $this->useCase->execute($updateRequest);

        return new JsonResponse([
            'status' => 'success',
            'message' => 'Task updated successfully'
        ], 200);
    }
}

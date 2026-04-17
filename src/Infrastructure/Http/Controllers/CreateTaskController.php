<?php

namespace yangpimpollo\Infrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use yangpimpollo\Application\DTOs\CreateTaskRequest;
use yangpimpollo\Application\UseCases\CreateTaskUseCase;

class CreateTaskController
{
    public function __construct(
        private readonly CreateTaskUseCase $useCase
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        // En un escenario real, aquí podrías usar un FormRequest de Laravel para validar
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $createRequest = new CreateTaskRequest(
            $data['title'],
            $data['description']
        );

        $task = $this->useCase->execute($createRequest);

        return new JsonResponse([
            'status' => 'success',
            'data' => [
                'id' => $task->id()->value,
                'title' => $task->title(),
                'status' => $task->status(),
                'createdAt' => $task->createdAt()->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }
}

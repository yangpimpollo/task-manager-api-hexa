<?php

namespace yangpimpollo\Infrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use yangpimpollo\Application\UseCases\ListTasksUseCase;

class ListTasksController
{
    public function __construct(
        private readonly ListTasksUseCase $useCase
    ) {}

    public function __invoke(): JsonResponse
    {
        $tasks = $this->useCase->execute();

        $data = array_map(function ($task) {
            return [
                'id' => $task->id()->value,
                'title' => $task->title(),
                'description' => $task->description(),
                'status' => $task->status(),
                'createdAt' => $task->createdAt()->format('Y-m-d H:i:s'),
            ];
        }, $tasks);

        return new JsonResponse([
            'status' => 'success',
            'count' => count($data),
            'data' => $data
        ]);
    }
}

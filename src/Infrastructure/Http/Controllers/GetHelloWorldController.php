<?php

namespace yangpimpollo\Infrastructure\Http\Controllers;

use Illuminate\Http\JsonResponse;
use yangpimpollo\Application\UseCases\GetHelloWorldUseCase;

class GetHelloWorldController
{
    public function __construct(
        private readonly GetHelloWorldUseCase $useCase
    ) {}

    public function __invoke(): JsonResponse
    {
        $message = $this->useCase->execute();

        return new JsonResponse([
            'status' => 'success',
            'data' => [
                'message' => $message
            ]
        ]);
    }
}

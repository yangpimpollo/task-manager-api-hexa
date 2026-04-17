<?php

namespace yangpimpollo\Application\UseCases;

class GetHelloWorldUseCase
{
    public function execute(): string
    {
        return "Hello World from Hexagonal Architecture!";
    }
}

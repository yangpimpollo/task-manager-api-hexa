<?php

namespace yangpimpollo\Application\DTOs;

readonly class CreateTaskRequest
{
    public function __construct(
        public string $title,
        public string $description
    ) {}
}

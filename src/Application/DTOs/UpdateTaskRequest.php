<?php

namespace yangpimpollo\Application\DTOs;

readonly class UpdateTaskRequest
{
    public function __construct(
        public string $id,
        public string $title,
        public string $description
    ) {}
}

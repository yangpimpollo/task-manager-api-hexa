<?php

namespace yangpimpollo\Domain\Entity;

use DateTimeImmutable;
use yangpimpollo\Domain\ValueObject\TaskId;

class Task
{
    public function __construct(
        private readonly TaskId $id,
        private string $title,
        private string $description,
        private string $status,
        private readonly DateTimeImmutable $createdAt
    ) {}

    public static function create(TaskId $id, string $title, string $description): self
    {
        return new self(
            $id,
            $title,
            $description,
            'pending',
            new DateTimeImmutable()
        );
    }

    public function id(): TaskId { return $this->id; }
    public function title(): string { return $this->title; }
    public function description(): string { return $this->description; }
    public function status(): string { return $this->status; }
    public function createdAt(): DateTimeImmutable { return $this->createdAt; }
    public function updateTitle(string $title): void { $this->title = $title; }
    public function updateDescription(string $description): void { $this->description = $description; }
    public function complete(): void { $this->status = 'completed'; }
}

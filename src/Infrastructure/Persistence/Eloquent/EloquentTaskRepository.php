<?php

namespace yangpimpollo\Infrastructure\Persistence\Eloquent;

use App\Models\Task as EloquentTask;
use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\ValueObject\TaskId;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use DateTimeImmutable;

class EloquentTaskRepository implements TaskRepositoryInterface
{
    public function save(Task $task): void
    {
        EloquentTask::updateOrCreate(
            ['id' => $task->id()->value],
            [
                'title' => $task->title(),
                'description' => $task->description(),
                'status' => $task->status(),
            ]
        );
    }

    public function findById(TaskId $id): ?Task
    {
        $eloquentTask = EloquentTask::find($id->value);

        if (!$eloquentTask) {
            return null;
        }

        return new Task(
            new TaskId($eloquentTask->id),
            $eloquentTask->title,
            $eloquentTask->description,
            $eloquentTask->status,
            new DateTimeImmutable($eloquentTask->created_at)
        );
    }

    public function findAll(): array
    {
        return EloquentTask::all()->map(function ($eloquentTask) {
            return new Task(
                new TaskId($eloquentTask->id),
                $eloquentTask->title,
                $eloquentTask->description,
                $eloquentTask->status,
                new DateTimeImmutable($eloquentTask->created_at)
            );
        })->toArray();
    }

    public function delete(TaskId $id): void
    {
        EloquentTask::destroy($id->value);
    }
}

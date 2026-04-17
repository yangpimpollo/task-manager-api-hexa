<?php

namespace Tests\Unit\Domain\Entity;

use PHPUnit\Framework\TestCase;
use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\ValueObject\TaskId;
use DateTimeImmutable;

class TaskTest extends TestCase
{
    public function test_should_create_task_entity(): void
    {
        $id = TaskId::random();
        $title = 'Test Task';
        $description = 'Test Description';
        
        $task = Task::create($id, $title, $description);
        
        $this->assertEquals($id, $task->id());
        $this->assertEquals($title, $task->title());
        $this->assertEquals($description, $task->description());
        $this->assertEquals('pending', $task->status());
        $this->assertInstanceOf(DateTimeImmutable::class, $task->createdAt());
    }

    public function test_should_update_title_and_description(): void
    {
        $task = Task::create(TaskId::random(), 'Original Title', 'Original Description');
        
        $task->updateTitle('New Title');
        $task->updateDescription('New Description');
        
        $this->assertEquals('New Title', $task->title());
        $this->assertEquals('New Description', $task->description());
    }

    public function test_should_complete_task(): void
    {
        $task = Task::create(TaskId::random(), 'Test Task', 'Test Description');
        
        $task->complete();
        
        $this->assertEquals('completed', $task->status());
    }
}

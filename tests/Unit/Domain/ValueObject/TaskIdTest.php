<?php

namespace Tests\Unit\Domain\ValueObject;

use PHPUnit\Framework\TestCase;
use yangpimpollo\Domain\ValueObject\TaskId;
use InvalidArgumentException;
use Illuminate\Support\Str;

class TaskIdTest extends TestCase
{
    public function test_should_create_valid_task_id(): void
    {
        $uuid = Str::uuid()->toString();
        $taskId = new TaskId($uuid);
        
        $this->assertEquals($uuid, $taskId->value);
    }

    public function test_should_throw_exception_for_invalid_uuid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new TaskId('invalid-uuid');
    }

    public function test_should_create_random_task_id(): void
    {
        $taskId = TaskId::random();
        
        $this->assertTrue(Str::isUuid($taskId->value));
    }
}

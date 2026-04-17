<?php

namespace yangpimpollo\Domain\Exception;

use Exception;
use yangpimpollo\Domain\ValueObject\TaskId;

class TaskNotFoundException extends Exception
{
    public static function fromId(TaskId $id): self
    {
        return new self(sprintf('Task with id <%s> was not found.', $id->value));
    }
}

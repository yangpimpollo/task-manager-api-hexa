<?php

namespace yangpimpollo\Domain\ValueObject;

use InvalidArgumentException;
use Illuminate\Support\Str;

readonly class TaskId
{
    public function __construct(
        public string $value
    ) {
        if (!Str::isUuid($this->value)) {
            throw new InvalidArgumentException(sprintf('<%s> does not allow the value <%s>.', static::class, $this->value));
        }
    }

    public static function random(): self
    {
        return new self(Str::uuid()->toString());
    }
}

<?php

declare(strict_types=1);

namespace Tests\Fixtures;

use STDW\ValueObject\ValueObjectAbstract;

final class NonSerializableVO extends ValueObjectAbstract
{
    private function __construct(
        private readonly mixed $value,
    ) {}

    public static function fromCallable(callable $callback): static
    {
        return new self($callback);
    }

    public function value(): mixed
    {
        return $this->value;
    }

    public function isValid(): bool
    {
        return true;
    }

    public function toString(): string
    {
        return 'non-serializable';
    }

    public function toArray(): array
    {
        return ['value' => 'non-serializable'];
    }
}

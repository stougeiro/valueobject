<?php declare(strict_types=1);

namespace STDW\ValueObject;


abstract class ValueObjectAbstract implements ValueObjectInterface
{
    /**
     * @return mixed
     */
    abstract public function value(): mixed;

    /**
     * @return string
     */
    public function hash(): string
    {
        return sha1(serialize($this->toArray()));
    }

    /**
     * @return bool
     */
    abstract public function isValid(): bool;

    /**
     * @return string
     */
    abstract public function toString(): string;

    /**
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;

    /**
     * @param ValueObjectInterface $other
     * @return bool
     */
    final public function equals(ValueObjectInterface $other): bool
    {
        return $other instanceof static
            && $this->toArray() === $other->toArray();
    }

    /**
     * Changes needed to turn this value object into $other.
     *
     * Keys present here but absent in $other are reported as null (removal).
     *
     * @param ValueObjectInterface $other
     * @return array<string, mixed>
     */
    final public function diff(ValueObjectInterface $other): array
    {
        $current = $this->toArray();
        $compare = $other->toArray();
        $changes = [];

        foreach ($current as $key => $value) {
            if ( ! array_key_exists($key, $compare)) {
                $changes[$key] = null;
                continue;
            }

            if ($value !== $compare[$key]) {
                $changes[$key] = $compare[$key];
            }
        }

        foreach ($compare as $key => $value) {
            if ( ! array_key_exists($key, $current)) {
                $changes[$key] = $value;
            }
        }

        return $changes;
    }

    /**
     * @return string
     */
    final public function __toString(): string
    {
        return $this->toString();
    }
}

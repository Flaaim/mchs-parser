<?php

namespace App\Shared\Domain\ValueObject;


use Ramsey\Uuid\Uuid;
use Webmozart\Assert\Assert;

class Id
{
    private string $value;
    public function __construct($value)
    {
        Assert::uuid($value);
        $this->value = mb_strtolower($value);
    }
    public function getValue(): string
    {
        return $this->value;
    }
    public function generate(): string
    {
        return Uuid::uuid4()->toString();
    }
    public function equals(Id $id): bool
    {
        return $this->value === $id->getValue();
    }
    public function __toString(): string
    {
        return $this->value;
    }
}

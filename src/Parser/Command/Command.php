<?php

namespace App\Parser\Command;

use Webmozart\Assert\Assert;

readonly class Command
{
    public function __construct(
        public string $id,
        public ?string $answerId = null
    ) {
        Assert::uuid($this->id);
    }
}

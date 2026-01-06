<?php

namespace App\Parser\Command;

readonly class Command
{
    public function __construct(
        public string $id,
        public ?string $answerId = null
    )
    {}
}

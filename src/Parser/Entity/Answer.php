<?php

namespace App\Parser\Entity;

use App\Shared\Domain\ValueObject\Id;

readonly class Answer
{
    public function __construct(
        private Id $id,
        private string $content,
        private bool $isCorrect
    ) {
    }

    public function getId(): Id
    {
        return $this->id;
    }
    public function getContent(): string
    {
        return $this->content;
    }
    public function isCorrect(): bool
    {
        return $this->isCorrect;
    }
}

<?php

namespace App\Parser\Entity;

use App\Shared\Domain\ValueObject\Id;
use Doctrine\Common\Collections\Collection;

readonly class Question
{
    public function __construct(
        private Id $id,
        private int $number,
        private string $content,
        private string $type,
        private Collection $answers
    ) {
    }
    public function getId(): Id
    {
        return $this->id;
    }
    public function getNumber(): int
    {
        return $this->number;
    }
    public function getContent(): string
    {
        return $this->content;
    }
    public function getType(): string
    {
        return $this->type;
    }
    public function getAnswers(): Collection
    {
        return $this->answers;
    }
}

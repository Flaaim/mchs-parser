<?php

namespace App\Parser\Entity;

use App\Shared\Domain\ValueObject\Id;

class Answer
{
    private function __construct(
        private readonly Id $id,
        private readonly string $content,
        private bool $isCorrect = false,
        private ?Question $question = null,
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
    public function getQuestion(): ?Question
    {
        return $this->question;
    }
    public static function fromArray(array $data, string $valid_answers): self
    {
        $answer = new self(
            $id = new Id($data['id']),
            $data['title'],
        );
        $answer->setCorrectAnswer($id, $valid_answers);

        return $answer;
    }
    public function appendQuestion(Question $question): void
    {
        $this->setQuestion($question);
    }
    private function setQuestion(Question $question): void
    {
        $this->question = $question;
    }

    private function setCorrectAnswer(Id $id, string $valid_answers): void
    {
        $answers = explode(',', $valid_answers);
        if (in_array($id->getValue(), $answers, true)) {
            $this->isCorrect = true;
        }
    }
}

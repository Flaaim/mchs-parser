<?php

namespace App\Parser\Entity;

use App\Shared\Domain\ValueObject\Id;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

readonly class Question
{
    private function __construct(
        private Id $id,
        private int $number,
        private string $content,
        private string $type,
        private Collection $answers = new ArrayCollection()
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

    public static function fromArray(array $data): self
    {
        $question = new self(
            new Id($data['id']),
            $data['question_number'],
            $data['current_question']['content'],
            $data['current_question']['type'],
        );

        if (!empty($data['current_answers'])) {
            foreach ($data['current_answers'] as $answer) {
                $answer = Answer::fromArray($answer, $data['valid_answers']);
                $question->answers->add($answer);

                $answer->appendQuestion($question);
            }
        }
        return $question;
    }
}

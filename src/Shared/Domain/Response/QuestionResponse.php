<?php

namespace App\Shared\Domain\Response;

use App\Parser\Entity\Answer;
use App\Parser\Entity\Question;
use App\Shared\Domain\ValueObject\Id;
use Doctrine\Common\Collections\Collection;

readonly class QuestionResponse implements \JsonSerializable
{
    private function __construct(
        private Id $id,
        private int $number,
        private string $content,
        private string $type,
        private Collection $answers
    )
    {}
    public static function fromQuestion(Question $question): self
    {
        return new self(
            $question->getId(),
            $question->getNumber(),
            $question->getContent(),
            $question->getType(),
            $question->getAnswers()
        );
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id->getValue(),
            'number' => $this->number,
            'content' => $this->content,
            'type' => $this->type,
            'answers' => array_map(function(Answer $answer) {
                return [
                    'id' => $answer->getId()->getValue(),
                    'content' => $answer->getContent(),
                    'isCorrect' => $answer->isCorrect()
                ];
            }, $this->answers->toArray()),
        ];
    }
}

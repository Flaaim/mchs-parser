<?php

namespace App\Parser\Service;

use App\Parser\Entity\Answer;
use App\Shared\Domain\ValueObject\Id;

readonly class AnswerBuilder
{
    public function buildAnswer(array $answer, string $valid_answers): Answer
    {
        return new Answer(
            $id = new Id($answer['id']),
            $answer['title'],
            $this->setUpCorrectAnswer($id, $valid_answers)
        );
    }

    private function setUpCorrectAnswer(Id $id, string $valid_answers): bool
    {
        $answers = explode(',', $valid_answers);
        if (in_array($id->getValue(), $answers, true)) {
            return true;
        }
        return false;
    }
}

<?php

namespace App\Parser\Service;

use App\Parser\Entity\Question;
use App\Shared\Domain\ValueObject\Id;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

readonly class QuestionBuilder
{
    public function __construct(private AnswerBuilder $answerBuilder)
    {
    }
    public function build(array $result): Question
    {
        return new Question(
            new Id($result['id']),
            $result['question_number'],
            $result['current_question']['content'],
            $result['current_question']['type'],
            $this->buildAnswers($result['current_answers'], $result['valid_answers'])
        );
    }
    private function buildAnswers(array $answers, string $valid_answers): Collection
    {
        $answersCollection = new ArrayCollection();
        foreach ($answers as $answer) {
            $answersCollection->add(
                $this->answerBuilder->buildAnswer($answer, $valid_answers)
            );
        }
        return $answersCollection;
    }
}

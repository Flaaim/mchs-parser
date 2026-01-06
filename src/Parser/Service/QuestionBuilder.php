<?php

namespace App\Parser\Service;

use App\Parser\Entity\Answer;
use App\Parser\Entity\Question;
use App\Shared\Domain\ValueObject\Id;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;


class QuestionBuilder
{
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
            $answersCollection->add(new Answer(
                $id = new Id($answer['id']),
                $answer['title'],
                $this->setUpCorrectAnswer($id, $valid_answers)
            ));
        }
        return $answersCollection;
    }
    private function setUpCorrectAnswer(Id $id, string $valid_answers): bool
    {
        $answers = explode(',', $valid_answers);
        foreach ($answers as $answer) {
            return $id->equals(new Id($answer));
        }
    }
}

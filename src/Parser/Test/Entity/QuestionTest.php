<?php

namespace App\Parser\Test\Entity;

use App\Parser\Entity\Question;
use App\Shared\Domain\ValueObject\Id;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

class QuestionTest extends TestCase
{
    public function testSuccess(): void
    {
        $question = Question::fromArray($this->dataQuestion());

        self::assertEquals('2bd7f71d-3ce3-4978-a356-1a2cbe9dea64', $question->getId()->getValue());
        self::assertEquals('При какой площади помещений категории А и Б по взрывопожарной опасности (кроме помещений, расположенных в зданиях и сооружениях по переработке и хранению зерна) его необходимо оборудовать автоматическими установками пожаротушения?', $question->getContent());
        self::assertCount(4, $question->getAnswers()->toArray());
        self::assertTrue($question->getAnswers()->toArray()[0]->isCorrect());
        self::assertFalse($question->getAnswers()->toArray()[1]->isCorrect());
        self::assertTrue($question->getAnswers()->toArray()[2]->isCorrect());
        self::assertFalse($question->getAnswers()->toArray()[3]->isCorrect());
    }

    private function dataQuestion(): array
    {
        return  [
            'id' => '2bd7f71d-3ce3-4978-a356-1a2cbe9dea64',
            'current_question' => [
                'id' => '50fd42d9-de9f-47c4-b8e0-de79cc11e71c',
                'content' => 'При какой площади помещений категории А и Б по взрывопожарной опасности (кроме помещений, расположенных в зданиях и сооружениях по переработке и хранению зерна) его необходимо оборудовать автоматическими установками пожаротушения?',
                'resources_path' => [],
                'type' => 'single',
                'is_additional' => false
            ],
            'current_answers' => [
                [
                    'id' => '42f2cfb8-31ca-4f9f-afc1-ca43f2644823',
                    'title' => '500 м2 и более',
                    'resources_path' => []
                ],
                [
                    'id' => '6a373459-ff73-4765-bc92-b7e0dc558e58',
                    'title' => '200 м2 и более',
                    'resources_path' => []
                ],
                [
                    'id' => 'e5da62c5-923e-478d-83b6-5e4ae41a0e91',
                    'title' => '300 м2 и более',
                    'resources_path' => []
                ],
                [
                    'id' => '78f864d0-d684-478f-9ff7-c322030ddf3c',
                    'title' => '400 м2 и более',
                    'resources_path' => []
                ]
            ],
            'questions_count' => 572,
            'question_number' => 1,
            'questions_statuses' => [],
            'valid_answer' => 'e5da62c5-923e-478d-83b6-5e4ae41a0e91',
            'questions_passed' => 0,
            'valid_answers' => 'e5da62c5-923e-478d-83b6-5e4ae41a0e91,42f2cfb8-31ca-4f9f-afc1-ca43f2644823'
        ];
    }
}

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
        $question = new Question(
            $id = new Id('2bd7f71d-3ce3-4978-a356-1a2cbe9dea64'),
            $number = 1,
            $content = 'При какой площади помещений категории А и Б по взрывопожарной опасности (кроме помещений, расположенных в зданиях и сооружениях по переработке и хранению зерна) его необходимо оборудовать автоматическими установками пожаротушения?',
                $type = 'single',
            $answers = new ArrayCollection([
                [
                    'id' => '42f2cfb8-31ca-4f9f-afc1-ca43f2644823',
                    'title' => '500 м2 и более',
                ],
                [
                    'id' => '6a373459-ff73-4765-bc92-b7e0dc558e58',
                    'title' => '200 м2 и более'
                ],
            ])
        );
        self::assertEquals($question->getId(), $id);
        self::assertEquals($question->getNumber(), $number);
        self::assertEquals($question->getContent(), $content);
        self::assertEquals($question->getType(), $type);
        self::assertEquals($question->getAnswers()->toArray(), $answers->toArray());
    }
}

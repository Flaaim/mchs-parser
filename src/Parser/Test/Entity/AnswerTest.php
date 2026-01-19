<?php

namespace App\Parser\Test\Entity;

use App\Parser\Entity\Answer;
use PHPUnit\Framework\TestCase;

class AnswerTest extends TestCase
{
    public function testSuccess(): void
    {
        $answer = Answer::fromArray(
            [
            'id' => '42f2cfb8-31ca-4f9f-afc1-ca43f2644823',
            'title' => '500 м2 и более',
            ],
            'e5da62c5-923e-478d-83b6-5e4ae41a0e91,42f2cfb8-31ca-4f9f-afc1-ca43f2644823'
        );
        self::assertEquals('42f2cfb8-31ca-4f9f-afc1-ca43f2644823', $answer->getId()->getValue());
        self::assertEquals('500 м2 и более', $answer->getContent());
        self::assertTrue($answer->isCorrect());
    }
}

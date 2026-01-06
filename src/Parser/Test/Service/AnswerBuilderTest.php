<?php

namespace App\Parser\Test\Service;

use App\Parser\Service\AnswerBuilder;
use PHPUnit\Framework\TestCase;

class AnswerBuilderTest extends TestCase
{
    public function testCorrectAnswer(): void
    {
        $builder = new AnswerBuilder();
        $answer = $builder->buildAnswer(
            [
                'id' => '42f2cfb8-31ca-4f9f-afc1-ca43f2644823',
                'title' => '500 м2 и более',
                'resources_path' => []
            ],
            'e5da62c5-923e-478d-83b6-5e4ae41a0e91,42f2cfb8-31ca-4f9f-afc1-ca43f2644823'
        );

        self::assertEquals('42f2cfb8-31ca-4f9f-afc1-ca43f2644823', $answer->getId()->getValue());
        self::assertEquals('500 м2 и более', $answer->getContent());
        self::assertTrue($answer->isCorrect());
    }

    public function testNotCorrectAnswer(): void
    {
        $builder = new AnswerBuilder();
        $answer = $builder->buildAnswer(
            [
                'id' => '78f864d0-d684-478f-9ff7-c322030ddf3c',
                'title' => '400 м2 и более',
                'resources_path' => []
            ],
            'e5da62c5-923e-478d-83b6-5e4ae41a0e91,42f2cfb8-31ca-4f9f-afc1-ca43f2644823'
        );
        self::assertEquals('78f864d0-d684-478f-9ff7-c322030ddf3c', $answer->getId()->getValue());
        self::assertEquals('400 м2 и более', $answer->getContent());
        self::assertFalse($answer->isCorrect());
    }

}

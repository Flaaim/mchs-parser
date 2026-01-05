<?php

namespace App\Shared\Domain\Test\ValueObject;

use App\Shared\Domain\ValueObject\Id;
use PHPUnit\Framework\TestCase;

class IdTest extends TestCase
{
    public function testSuccess(): void
    {
        $id = new Id($expected = '0b0df4b3-8c8b-4db6-bf02-8699d60f2d91');
        self::assertEquals($expected, $id->getValue());
    }

    public function testCase(): void
    {
        $value = mb_strtoupper('0b0df4b3-8c8b-4db6-bf02-8699d60f2d91');
        $id = new Id($value);
        self::assertEquals(mb_strtolower($value), $id->getValue());
    }

    public function testEmpty(): void
    {
        self::expectException(\InvalidArgumentException::class);
        new Id('');
    }
    public function testInvalid(): void
    {
        self::expectException(\InvalidArgumentException::class);
        new Id('invalid');
    }

    public function testEquals(): void
    {
        $id1 = new Id('0b0df4b3-8c8b-4db6-bf02-8699d60f2d91');
        $id2 = new Id('bbda47ed-250c-4716-921a-953a82ecf90d');
        self::assertFalse($id1->equals($id2));
        self::assertTrue($id1->equals($id1));
    }

}

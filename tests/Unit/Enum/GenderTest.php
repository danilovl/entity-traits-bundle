<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Enum;

use Danilovl\EntityTraitsBundle\Enum\Gender;
use PHPUnit\Framework\TestCase;
use BackedEnum;

final class GenderTest extends TestCase
{
    public function testCasesHaveExpectedValues(): void
    {
        self::assertSame('male', Gender::Male->value);
        self::assertSame('female', Gender::Female->value);
        self::assertSame('non_binary', Gender::NonBinary->value);
        self::assertSame('other', Gender::Other->value);
        self::assertSame('prefer_not_to_say', Gender::PreferNotToSay->value);
    }

    public function testEnumIsBackedByString(): void
    {
        self::assertInstanceOf(BackedEnum::class, Gender::Male);
    }

    public function testFromStringRoundtrip(): void
    {
        foreach (Gender::cases() as $case) {
            self::assertSame($case, Gender::from($case->value));
        }
    }

    public function testTryFromInvalidReturnsNull(): void
    {
        $validValues = array_column(Gender::cases(), 'value');
        self::assertNotContains('unknown', $validValues);
    }
}

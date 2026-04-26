<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Enum;

use Danilovl\EntityTraitsBundle\Enum\IdentityStrategy;
use PHPUnit\Framework\TestCase;

final class IdentityStrategyTest extends TestCase
{
    public function testCasesHaveExpectedValues(): void
    {
        self::assertSame('int', IdentityStrategy::Int->value);
        self::assertSame('uuid', IdentityStrategy::Uuid->value);
        self::assertSame('ulid', IdentityStrategy::Ulid->value);
    }

    public function testHasExactlyThreeCases(): void
    {
        self::assertCount(3, IdentityStrategy::cases());
    }

    public function testTryFromInvalid(): void
    {
        $validValues = array_column(IdentityStrategy::cases(), 'value');
        self::assertNotContains('snowflake', $validValues);
    }
}

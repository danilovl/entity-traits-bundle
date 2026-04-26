<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Enum;

use Danilovl\EntityTraitsBundle\Enum\RobotsDirective;
use PHPUnit\Framework\TestCase;

final class RobotsDirectiveTest extends TestCase
{
    public function testCasesHaveExpectedValues(): void
    {
        self::assertSame('index', RobotsDirective::Index->value);
        self::assertSame('noindex', RobotsDirective::NoIndex->value);
        self::assertSame('follow', RobotsDirective::Follow->value);
        self::assertSame('nofollow', RobotsDirective::NoFollow->value);
        self::assertSame('index, follow', RobotsDirective::IndexFollow->value);
        self::assertSame('noindex, nofollow', RobotsDirective::NoIndexNoFollow->value);
        self::assertSame('noarchive', RobotsDirective::NoArchive->value);
        self::assertSame('nosnippet', RobotsDirective::NoSnippet->value);
    }

    public function testValuesAreUnique(): void
    {
        $values = array_map(static fn (RobotsDirective $d) => $d->value, RobotsDirective::cases());

        self::assertSame($values, array_unique($values));
    }
}

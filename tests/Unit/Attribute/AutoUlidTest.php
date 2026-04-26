<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Attribute;

use Danilovl\EntityTraitsBundle\Attribute\AutoUlid;
use PHPUnit\Framework\TestCase;

final class AutoUlidTest extends TestCase
{
    public function testDefaultProperty(): void
    {
        self::assertSame('ulid', (new AutoUlid)->property);
    }

    public function testCustomProperty(): void
    {
        self::assertSame('publicId', (new AutoUlid(property: 'publicId'))->property);
    }
}

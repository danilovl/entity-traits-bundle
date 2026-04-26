<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Attribute;

use Danilovl\EntityTraitsBundle\Attribute\AutoUuid;
use PHPUnit\Framework\TestCase;

final class AutoUuidTest extends TestCase
{
    public function testDefaultProperty(): void
    {
        self::assertSame('uuid', (new AutoUuid)->property);
    }

    public function testCustomProperty(): void
    {
        self::assertSame('externalId', (new AutoUuid(property: 'externalId'))->property);
    }
}

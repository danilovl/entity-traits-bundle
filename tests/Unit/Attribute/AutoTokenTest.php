<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Attribute;

use Danilovl\EntityTraitsBundle\Attribute\AutoToken;
use PHPUnit\Framework\TestCase;

final class AutoTokenTest extends TestCase
{
    public function testDefaults(): void
    {
        $attr = new AutoToken;

        self::assertSame('token', $attr->property);
        self::assertSame(32, $attr->length);
    }

    public function testCustomValues(): void
    {
        $attr = new AutoToken(property: 'apiKey', length: 64);

        self::assertSame('apiKey', $attr->property);
        self::assertSame(64, $attr->length);
    }
}

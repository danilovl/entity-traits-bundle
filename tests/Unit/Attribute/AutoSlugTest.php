<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Attribute;

use Danilovl\EntityTraitsBundle\Attribute\AutoSlug;
use PHPUnit\Framework\TestCase;

final class AutoSlugTest extends TestCase
{
    public function testDefaults(): void
    {
        $attr = new AutoSlug;

        self::assertSame('name', $attr->from);
        self::assertTrue($attr->unique);
    }

    public function testCustomValues(): void
    {
        $attr = new AutoSlug(from: 'title', unique: false);

        self::assertSame('title', $attr->from);
        self::assertFalse($attr->unique);
    }
}

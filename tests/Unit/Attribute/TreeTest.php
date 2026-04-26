<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Attribute;

use Danilovl\EntityTraitsBundle\Attribute\Tree;
use PHPUnit\Framework\TestCase;

final class TreeTest extends TestCase
{
    public function testDefaults(): void
    {
        $attr = new Tree;

        self::assertSame('/', $attr->separator);
        self::assertSame('path', $attr->pathProperty);
        self::assertSame('depth', $attr->depthProperty);
        self::assertSame('id', $attr->identifier);
    }

    public function testCustomValues(): void
    {
        $attr = new Tree(
            separator: '.',
            pathProperty: 'materializedPath',
            depthProperty: 'level',
            identifier: 'uuid',
        );

        self::assertSame('.', $attr->separator);
        self::assertSame('materializedPath', $attr->pathProperty);
        self::assertSame('level', $attr->depthProperty);
        self::assertSame('uuid', $attr->identifier);
    }
}

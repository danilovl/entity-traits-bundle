<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Required;

use Danilovl\EntityTraitsBundle\Trait\Required\Content\{
    NameTrait,
    TitleTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Counter\ViewsCountTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Status\ActiveTrait;
use PHPUnit\Framework\TestCase;

/**
 * Smoke test confirming Required-variant traits expose the same getter/setter
 * surface but with non-nullable types. Detailed helper-method coverage lives in
 * the Optional/* trait test files since the helpers are identical between
 * variants.
 */
final class RequiredTraitsTest extends TestCase
{
    public function testNameTraitNonNullable(): void
    {
        $entity = new class() {
            use NameTrait;
        };
        $entity->setName('Bob');

        self::assertSame('Bob', $entity->getName());
    }

    public function testTitleTraitNonNullable(): void
    {
        $entity = new class() {
            use TitleTrait;
        };
        $entity->setTitle('Hello');

        self::assertSame('Hello', $entity->getTitle());
    }

    public function testActiveTraitDefault(): void
    {
        $entity = new class() {
            use ActiveTrait;
        };

        self::assertFalse($entity->isActive());
        $entity->toggleActive();
        self::assertTrue($entity->isActive());
    }

    public function testViewsCountIncrement(): void
    {
        $entity = new class() {
            use ViewsCountTrait;
        };
        $entity->incrementViewsCount();

        self::assertSame(1, $entity->getViewsCount());
    }
}

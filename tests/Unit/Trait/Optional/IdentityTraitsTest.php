<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Identity\{
    IdTrait,
    UlidTrait,
    UuidTrait
};
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\{
    Ulid,
    Uuid
};

final class IdentityTraitsTest extends TestCase
{
    public function testIdTraitDefaults(): void
    {
        $entity = new class() {
            use IdTrait;
        };

        self::assertNull($entity->getId());
        self::assertTrue($entity->isNew());
    }

    public function testUlidTraitGeneratesIdInConstructor(): void
    {
        $entity = new class() {
            use UlidTrait;
        };

        self::assertInstanceOf(Ulid::class, $entity->getId());
        self::assertFalse($entity->isNew());
    }

    public function testUuidTraitGeneratesIdInConstructor(): void
    {
        $entity = new class() {
            use UuidTrait;
        };

        self::assertInstanceOf(Uuid::class, $entity->getId());
        self::assertFalse($entity->isNew());
    }
}

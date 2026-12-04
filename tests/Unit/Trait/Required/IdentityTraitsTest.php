<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Required;

use Danilovl\EntityTraitsBundle\Trait\Required\Identity\{
    IdTrait,
    UlidTrait,
    UuidTrait
};
use Error;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\{
    Ulid,
    Uuid
};

final class IdentityTraitsTest extends TestCase
{
    public function testIdTraitNewEntity(): void
    {
        $entity = new class() {
            use IdTrait;
        };

        self::assertTrue($entity->isNew());
    }

    public function testIdTraitGetIdThrowsBeforeAssignment(): void
    {
        $entity = new class() {
            use IdTrait;
        };

        $this->expectException(Error::class);
        $id = $entity->getId();
        $message = 'Expected Error not thrown, got: ' . $id;
        self::fail($message);
    }

    public function testUlidTraitConstructorAssigns(): void
    {
        $entity = new class() {
            use UlidTrait;
        };

        self::assertFalse($entity->isNew());
        self::assertInstanceOf(Ulid::class, $entity->getId());
    }

    public function testUuidTraitConstructorAssigns(): void
    {
        $entity = new class() {
            use UuidTrait;
        };

        self::assertFalse($entity->isNew());
        self::assertInstanceOf(Uuid::class, $entity->getId());
    }
}

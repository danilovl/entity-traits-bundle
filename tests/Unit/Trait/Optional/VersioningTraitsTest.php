<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Versioning\{
    RevisionTrait,
    VersionTrait
};
use PHPUnit\Framework\TestCase;

final class VersioningTraitsTest extends TestCase
{
    public function testRevisionIncrement(): void
    {
        $entity = new class() {
            use RevisionTrait;
        };
        $entity->setRevision(0);
        $entity->incrementRevision();
        $entity->incrementRevision();

        self::assertSame(2, $entity->getRevision());
    }

    public function testVersion(): void
    {
        $entity = new class() {
            use VersionTrait;
        };
        $entity->setVersion(5);
        self::assertSame(5, $entity->getVersion());
    }
}

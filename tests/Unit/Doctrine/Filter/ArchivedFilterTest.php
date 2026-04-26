<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Doctrine\Filter\ArchivedFilter;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Timestampable\FixtureArchivable;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\Persistence\Mapping\RuntimeReflectionService;
use PHPUnit\Framework\TestCase;

final class ArchivedFilterTest extends TestCase
{
    public function testReturnsConstraintForArchivableEntity(): void
    {
        $sql = $this->createFilter()->addFilterConstraint(
            $this->metadata(FixtureArchivable::class),
            'fx',
        );

        self::assertSame('fx.archived_at IS NULL', $sql);
    }

    public function testReturnsEmptyForUnmarkedEntity(): void
    {
        $sql = $this->createFilter()->addFilterConstraint(
            $this->metadata(FixturePlain::class),
            'fx',
        );

        self::assertSame('', $sql);
    }

    private function createFilter(): ArchivedFilter
    {
        $em = $this->createStub(EntityManagerInterface::class);

        return new ArchivedFilter($em);
    }

    /**
     * @param class-string<object> $className
     * @return ClassMetadata<object>
     */
    private function metadata(string $className): ClassMetadata
    {
        $metadata = new ClassMetadata($className);
        $metadata->initializeReflection(new RuntimeReflectionService);

        return $metadata;
    }
}

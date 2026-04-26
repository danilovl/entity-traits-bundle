<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Doctrine\Filter\SoftDeleteFilter;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Timestampable\FixtureSoftDeletable;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\Persistence\Mapping\RuntimeReflectionService;
use PHPUnit\Framework\TestCase;

final class SoftDeleteFilterTest extends TestCase
{
    public function testReturnsConstraintForSoftDeletableEntity(): void
    {
        $sql = $this->createFilter()->addFilterConstraint(
            $this->metadata(FixtureSoftDeletable::class),
            'fx',
        );

        self::assertSame('fx.deleted_at IS NULL', $sql);
    }

    public function testReturnsEmptyForUnmarkedEntity(): void
    {
        $sql = $this->createFilter()->addFilterConstraint(
            $this->metadata(FixturePlain::class),
            'fx',
        );

        self::assertSame('', $sql);
    }

    private function createFilter(): SoftDeleteFilter
    {
        $em = $this->createStub(EntityManagerInterface::class);

        return new SoftDeleteFilter($em);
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

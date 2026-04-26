<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Doctrine\Filter\PublishedFilter;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Timestampable\FixturePublishable;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\Persistence\Mapping\RuntimeReflectionService;
use PHPUnit\Framework\TestCase;

final class PublishedFilterTest extends TestCase
{
    public function testReturnsConstraintForPublishableEntity(): void
    {
        $sql = $this->createFilter()->addFilterConstraint(
            $this->metadata(FixturePublishable::class),
            'fx',
        );

        self::assertSame(
            '(fx.published_at IS NOT NULL AND fx.published_at <= CURRENT_TIMESTAMP)',
            $sql,
        );
    }

    public function testReturnsEmptyForUnmarkedEntity(): void
    {
        $sql = $this->createFilter()->addFilterConstraint(
            $this->metadata(FixturePlain::class),
            'fx',
        );

        self::assertSame('', $sql);
    }

    private function createFilter(): PublishedFilter
    {
        $em = $this->createStub(EntityManagerInterface::class);

        return new PublishedFilter($em);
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

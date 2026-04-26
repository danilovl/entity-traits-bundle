<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Doctrine\Filter\ActiveFilter;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Status\FixtureActive;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\Persistence\Mapping\RuntimeReflectionService;
use PHPUnit\Framework\TestCase;

final class ActiveFilterTest extends TestCase
{
    public function testReturnsConstraintForActiveEntity(): void
    {
        $sql = $this->createFilter()->addFilterConstraint(
            $this->metadata(FixtureActive::class),
            'fx',
        );

        self::assertSame('fx.active = TRUE', $sql);
    }

    public function testReturnsEmptyForUnmarkedEntity(): void
    {
        $sql = $this->createFilter()->addFilterConstraint(
            $this->metadata(FixturePlain::class),
            'fx',
        );

        self::assertSame('', $sql);
    }

    private function createFilter(): ActiveFilter
    {
        $em = $this->createStub(EntityManagerInterface::class);

        return new ActiveFilter($em);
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

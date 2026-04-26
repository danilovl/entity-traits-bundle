<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Doctrine\Filter\{
    ActiveFilter,
    ArchivedFilter,
    PublishedFilter,
    SoftDeleteFilter
};
use Danilovl\EntityTraitsBundle\Tests\Functional\AbstractFunctionalTestCase;
use Doctrine\ORM\EntityManagerInterface;

final class FilterRegistrationTest extends AbstractFunctionalTestCase
{
    public function testFilterServicesArePresent(): void
    {
        $container = self::bootBundleKernel();

        self::assertTrue($container->has(SoftDeleteFilter::class));
        self::assertTrue($container->has(PublishedFilter::class));
        self::assertTrue($container->has(ActiveFilter::class));
        self::assertTrue($container->has(ArchivedFilter::class));
    }

    public function testFiltersInstantiateGivenAnEntityManager(): void
    {
        $container = self::bootBundleKernel();

        $em = $this->createStub(EntityManagerInterface::class);

        // Filter constructors take an EntityManagerInterface; the container-built
        // service is injected by Doctrine when filters are enabled. Here we just
        // verify the class itself is loadable and constructs cleanly.
        self::assertInstanceOf(SoftDeleteFilter::class, new SoftDeleteFilter($em));
        self::assertInstanceOf(PublishedFilter::class, new PublishedFilter($em));
        self::assertInstanceOf(ActiveFilter::class, new ActiveFilter($em));
        self::assertInstanceOf(ArchivedFilter::class, new ArchivedFilter($em));
    }
}

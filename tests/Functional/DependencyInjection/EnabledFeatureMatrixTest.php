<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\DependencyInjection;

use Danilovl\EntityTraitsBundle\EventListener\{
    AutoIdentifierListener,
    BlameableListener,
    RevisionListener,
    SluggableListener,
    SoftDeletableListener,
    TimestampableListener,
    TreePathListener
};
use Danilovl\EntityTraitsBundle\Tests\Functional\AbstractFunctionalTestCase;
use PHPUnit\Framework\Attributes\{
    DataProvider
};
use Generator;

/**
 * Cross-checks every combination of enable flags. Each flag must independently
 * keep / remove its listener and must not affect siblings.
 */
final class EnabledFeatureMatrixTest extends AbstractFunctionalTestCase
{
    #[DataProvider('featureListenerProvider')]
    public function testListenerPresentWhenEnabled(string $feature, string $listenerClass): void
    {
        $container = self::bootBundleKernel([$feature => ['enabled' => true]]);

        self::assertTrue($container->has($listenerClass));
    }

    #[DataProvider('featureListenerProvider')]
    public function testListenerAbsentWhenDisabled(string $feature, string $listenerClass): void
    {
        $container = self::bootBundleKernel([$feature => ['enabled' => false]]);

        self::assertFalse($container->has($listenerClass));
    }

    public function testOneDisabledKeepsOthers(): void
    {
        $container = self::bootBundleKernel(['blameable' => ['enabled' => false]]);

        self::assertFalse($container->has(BlameableListener::class));
        self::assertTrue($container->has(TimestampableListener::class));
        self::assertTrue($container->has(SluggableListener::class));
        self::assertTrue($container->has(SoftDeletableListener::class));
    }

    public function testAllDisabledKeepsAuxiliaryListeners(): void
    {
        $bundleConfig = [
            'timestampable' => ['enabled' => false],
            'blameable' => ['enabled' => false],
            'sluggable' => ['enabled' => false],
            'soft_delete' => ['enabled' => false],
        ];
        $container = self::bootBundleKernel($bundleConfig);

        self::assertFalse($container->has(TimestampableListener::class));
        self::assertFalse($container->has(BlameableListener::class));
        self::assertFalse($container->has(SluggableListener::class));
        self::assertFalse($container->has(SoftDeletableListener::class));

        // Auxiliary listeners are not gated and stay registered.
        self::assertTrue($container->has(AutoIdentifierListener::class));
        self::assertTrue($container->has(TreePathListener::class));
        self::assertTrue($container->has(RevisionListener::class));
    }

    /**
     * @return Generator<array-key, array{string, class-string}>
     */
    public static function featureListenerProvider(): Generator
    {
        yield ['timestampable', TimestampableListener::class];
        yield ['blameable', BlameableListener::class];
        yield ['sluggable', SluggableListener::class];
        yield ['soft_delete', SoftDeletableListener::class];
    }
}

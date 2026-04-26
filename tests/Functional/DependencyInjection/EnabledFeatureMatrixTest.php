<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\DependencyInjection;

use Danilovl\EntityTraitsBundle\EventListener\{
    AutoIdentifierListener,
    BlameableListener,
    RevisionListener,
    SluggableListener,
    SoftDeletableListener,
    TimestampableListener,
    TreePathListener};
use Danilovl\EntityTraitsBundle\Tests\Functional\AbstractFunctionalTestCase;
use PHPUnit\Framework\Attributes\{
    DataProvider};

/**
 * Cross-checks every combination of enable flags. Each flag must independently
 * keep / remove its listener and must not affect siblings.
 */
final class EnabledFeatureMatrixTest extends AbstractFunctionalTestCase
{
    /**
     * @return iterable<array{string, class-string}>
     */
    public static function featureListenerProvider(): iterable
    {
        yield ['timestampable', TimestampableListener::class];
        yield ['blameable', BlameableListener::class];
        yield ['sluggable', SluggableListener::class];
        yield ['soft_delete', SoftDeletableListener::class];
    }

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

    public function testDisablingOneFeatureDoesNotAffectOthers(): void
    {
        $container = self::bootBundleKernel(['blameable' => ['enabled' => false]]);

        self::assertFalse($container->has(BlameableListener::class));
        self::assertTrue($container->has(TimestampableListener::class));
        self::assertTrue($container->has(SluggableListener::class));
        self::assertTrue($container->has(SoftDeletableListener::class));
    }

    public function testDisablingAllFeaturesKeepsAuxiliaryListenersAlive(): void
    {
        $container = self::bootBundleKernel([
            'timestampable' => ['enabled' => false],
            'blameable' => ['enabled' => false],
            'sluggable' => ['enabled' => false],
            'soft_delete' => ['enabled' => false],
        ]);

        self::assertFalse($container->has(TimestampableListener::class));
        self::assertFalse($container->has(BlameableListener::class));
        self::assertFalse($container->has(SluggableListener::class));
        self::assertFalse($container->has(SoftDeletableListener::class));

        // Auxiliary listeners are not gated and stay registered.
        self::assertTrue($container->has(AutoIdentifierListener::class));
        self::assertTrue($container->has(TreePathListener::class));
        self::assertTrue($container->has(RevisionListener::class));
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\EventListener;

use Danilovl\EntityTraitsBundle\EventListener\{
    AutoIdentifierListener,
    BlameableListener,
    LastLoginAtListener,
    RequestContextListener,
    RevisionListener,
    SluggableListener,
    SoftDeletableListener,
    TagsNormalizationListener,
    TimestampableListener,
    TreePathListener
};
use Danilovl\EntityTraitsBundle\Tests\Functional\AbstractFunctionalTestCase;
use PHPUnit\Framework\Attributes\{
    DataProvider
};
use Generator;

final class ListenerRegistrationTest extends AbstractFunctionalTestCase
{
    /**
     * @param class-string $serviceId
     */
    #[DataProvider('alwaysRegisteredListenersProvider')]
    public function testListenerIsRegistered(string $serviceId): void
    {
        $container = self::bootBundleKernel();

        $message = $serviceId . ' should be registered';
        self::assertTrue($container->has($serviceId), $message);
        self::assertInstanceOf($serviceId, $container->get($serviceId));
    }

    public function testTimestampListenerRegistered(): void
    {
        $container = self::bootBundleKernel();

        self::assertTrue($container->has(TimestampableListener::class));
    }

    public function testTimestampListenerRemovedIfOff(): void
    {
        $container = self::bootBundleKernel(['timestampable' => ['enabled' => false]]);

        self::assertFalse($container->has(TimestampableListener::class));
    }

    public function testBlameableListenerRegisteredByDefault(): void
    {
        $container = self::bootBundleKernel();

        self::assertFalse($container->has(BlameableListener::class));
    }

    public function testBlameableListenerRemovedWhenDisabled(): void
    {
        $container = self::bootBundleKernel(['blameable' => ['enabled' => false]]);

        self::assertFalse($container->has(BlameableListener::class));
    }

    public function testSluggableListenerRegisteredByDefault(): void
    {
        $container = self::bootBundleKernel();

        self::assertTrue($container->has(SluggableListener::class));
    }

    public function testSluggableListenerRemovedWhenDisabled(): void
    {
        $container = self::bootBundleKernel(['sluggable' => ['enabled' => false]]);

        self::assertFalse($container->has(SluggableListener::class));
    }

    public function testSoftDeleteListenerRegistered(): void
    {
        $container = self::bootBundleKernel();

        self::assertTrue($container->has(SoftDeletableListener::class));
    }

    public function testSoftDeleteListenerRemovedIfOff(): void
    {
        $container = self::bootBundleKernel(['soft_delete' => ['enabled' => false]]);

        self::assertFalse($container->has(SoftDeletableListener::class));
    }

    /**
     * @return Generator<array-key, array{class-string}>
     */
    public static function alwaysRegisteredListenersProvider(): Generator
    {
        yield [AutoIdentifierListener::class];
        yield [LastLoginAtListener::class];
        yield [RequestContextListener::class];
        yield [RevisionListener::class];
        yield [TagsNormalizationListener::class];
        yield [TreePathListener::class];
    }
}

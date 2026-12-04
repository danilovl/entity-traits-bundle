<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\EntityTraitsExtension;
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
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\DependencyInjection\{
    ContainerBuilder,
    Definition
};
use Generator;

/**
 * Validates that listener service definitions in the bundle's services.php
 * carry the expected `doctrine.event_listener` / `kernel.event_listener` tags.
 *
 * Walks the uncompiled ContainerBuilder so tag metadata is preserved.
 */
final class ListenerTaggingTest extends TestCase
{
    /**
     * @param list<string> $expectedEvents
     */
    #[DataProvider('provideListenerHasExpectedDoctrineTagsCases')]
    public function testListenerHasExpectedDoctrineTags(string $serviceId, array $expectedEvents): void
    {
        $definition = $this->loadDefinition($serviceId);
        $tags = $definition->getTag('doctrine.event_listener');

        $message = $serviceId . ' tag count mismatch';
        self::assertCount(count($expectedEvents), $tags, $message);

        $events = array_map(static fn (array $tag) => $tag['event'], $tags);
        self::assertSame($expectedEvents, $events);
    }

    public function testLastLoginListenerHasKernelTag(): void
    {
        $definition = $this->loadDefinition(LastLoginAtListener::class);
        $tags = $definition->getTag('kernel.event_listener');

        self::assertCount(1, $tags);
        self::assertSame('Symfony\\Component\\Security\\Http\\Event\\LoginSuccessEvent', $tags[0]['event']);
        self::assertSame('onLoginSuccess', $tags[0]['method']);
    }

    /**
     * @return Generator<array-key, array{class-string, list<string>}>
     */
    public static function provideListenerHasExpectedDoctrineTagsCases(): Generator
    {
        yield [TimestampableListener::class, ['prePersist', 'preUpdate']];
        yield [BlameableListener::class, ['prePersist', 'preUpdate']];
        yield [SluggableListener::class, ['prePersist', 'preUpdate']];
        yield [SoftDeletableListener::class, ['onFlush']];
        yield [RequestContextListener::class, ['prePersist']];
        yield [RevisionListener::class, ['onFlush']];
        yield [TreePathListener::class, ['prePersist', 'preUpdate', 'postPersist']];
        yield [TagsNormalizationListener::class, ['prePersist', 'preUpdate']];
        yield [AutoIdentifierListener::class, ['prePersist']];
    }

    private function loadDefinition(string $serviceId): Definition
    {
        $container = new ContainerBuilder;
        $extension = new EntityTraitsExtension;
        // Pass a config that explicitly enables every gated listener so we can
        // inspect their tags. (Default config disables blameable.)
        $configs = [
            ['blameable' => ['enabled' => true]],
        ];
        $extension->load($configs, $container);

        $message = $serviceId . ' missing from container';
        self::assertTrue($container->hasDefinition($serviceId), $message);

        return $container->getDefinition($serviceId);
    }
}

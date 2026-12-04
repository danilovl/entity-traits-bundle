<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\EventListener\{
    BlameableListener,
    SluggableListener,
    TimestampableListener
};
use Danilovl\EntityTraitsBundle\Tests\Functional\AbstractFunctionalTestCase;
use Psr\Clock\ClockInterface;
use ReflectionClass;

/**
 * Verifies that listeners receive the right collaborators (config object, clock,
 * etc.) when the container builds them — i.e. the wiring of EntityTraitsConfig
 * actually flows into the listeners.
 */
final class ListenerWiringTest extends AbstractFunctionalTestCase
{
    public function testBlameableListenerReceivesConfig(): void
    {
        $bundleConfig = [
            'blameable' => [
                'enabled' => true,
                'user_class' => 'App\\Entity\\Custom',
                'use_username_string' => true,
            ],
        ];
        $container = self::bootBundleKernel($bundleConfig);

        /** @var BlameableListener $listener */
        $listener = $container->get(BlameableListener::class);

        self::assertTrue($listener->isUseUsernameString());
    }

    public function testSluggableListenerReceivesConfig(): void
    {
        $bundleConfig = [
            'sluggable' => ['fallback_field' => 'title'],
        ];
        $container = self::bootBundleKernel($bundleConfig);

        /** @var SluggableListener $listener */
        $listener = $container->get(SluggableListener::class);

        $reflection = new ReflectionClass($listener);
        $field = $reflection->getProperty('fallbackField');
        self::assertSame('title', $field->getValue($listener));
    }

    public function testTimestampableListenerHasClock(): void
    {
        $container = self::bootBundleKernel();

        /** @var TimestampableListener $listener */
        $listener = $container->get(TimestampableListener::class);

        $reflection = new ReflectionClass($listener);
        $clock = $reflection->getProperty('clock')->getValue($listener);

        self::assertInstanceOf(ClockInterface::class, $clock);
    }

    public function testEntityTraitsConfigSharedAsSingleton(): void
    {
        $container = self::bootBundleKernel();

        $first = $container->get(EntityTraitsConfig::class);
        $second = $container->get(EntityTraitsConfig::class);

        self::assertSame($first, $second);
    }
}

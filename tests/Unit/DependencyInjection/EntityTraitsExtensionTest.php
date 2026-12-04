<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\DependencyInjection;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\DependencyInjection\EntityTraitsExtension;
use Danilovl\EntityTraitsBundle\EventListener\{
    BlameableListener,
    SluggableListener,
    SoftDeletableListener,
    TimestampableListener
};
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class EntityTraitsExtensionTest extends TestCase
{
    public function testRegistersEntityTraitsConfigService(): void
    {
        $container = $this->load([]);

        self::assertTrue($container->hasDefinition(EntityTraitsConfig::class));

        $definition = $container->getDefinition(EntityTraitsConfig::class);
        $arguments = $definition->getArguments();

        self::assertSame('', $arguments[0]);
        self::assertSame('name', $arguments[1]);
        self::assertSame(500, $arguments[2]);
        self::assertSame(0, $arguments[3]);
        self::assertTrue($arguments[4]);
        self::assertFalse($arguments[5]);
        self::assertSame('int', $arguments[6]);
        self::assertSame('UTC', $arguments[7]);
    }

    public function testConfigReceivesCustomValues(): void
    {
        $config = [
            'blameable' => [
                'user_class' => 'App\\Entity\\User',
            ],
            'sluggable' => [
                'fallback_field' => 'title',
            ],
            'request_context' => [
                'user_agent_max_length' => 250,
            ],
            'last_login_at' => [
                'throttle_seconds' => 60,
            ],
            'tags' => [
                'lowercase' => false,
            ],
        ];
        $container = $this->load($config);

        $args = $container->getDefinition(EntityTraitsConfig::class)->getArguments();

        self::assertSame('App\\Entity\\User', $args[0]);
        self::assertSame('title', $args[1]);
        self::assertSame(250, $args[2]);
        self::assertSame(60, $args[3]);
        self::assertFalse($args[4]);
    }

    public function testTimestampListenerRemovedIfOff(): void
    {
        $container = $this->load(['timestampable' => ['enabled' => false]]);

        self::assertFalse($container->hasDefinition(TimestampableListener::class));
    }

    public function testBlameableListenerRemovedWhenDisabled(): void
    {
        $container = $this->load(['blameable' => ['enabled' => false]]);

        self::assertFalse($container->hasDefinition(BlameableListener::class));
    }

    public function testSluggableListenerRemovedWhenDisabled(): void
    {
        $container = $this->load(['sluggable' => ['enabled' => false]]);

        self::assertFalse($container->hasDefinition(SluggableListener::class));
    }

    public function testSoftDeleteListenerRemovedIfOff(): void
    {
        $container = $this->load(['soft_delete' => ['enabled' => false]]);

        self::assertFalse($container->hasDefinition(SoftDeletableListener::class));
    }

    public function testDefaultEnabledListenersArePresent(): void
    {
        // Defaults: timestampable=true, sluggable=true, soft_delete=true,
        //           blameable=false (opt-in because it requires a user_class).
        $container = $this->load([]);

        self::assertTrue($container->hasDefinition(TimestampableListener::class));
        self::assertTrue($container->hasDefinition(SluggableListener::class));
        self::assertTrue($container->hasDefinition(SoftDeletableListener::class));
        self::assertFalse($container->hasDefinition(BlameableListener::class));
    }

    public function testBlameableListenerPresentWhenEnabled(): void
    {
        $container = $this->load(['blameable' => ['enabled' => true]]);

        self::assertTrue($container->hasDefinition(BlameableListener::class));
    }

    public function testAliasMatchesConstant(): void
    {
        self::assertSame('danilovl_entity_traits', EntityTraitsExtension::ALIAS);
        $alias = (new EntityTraitsExtension)->getAlias();
        self::assertSame('danilovl_entity_traits', $alias);
    }

    /**
     * @param array<string, mixed> $config
     */
    private function load(array $config): ContainerBuilder
    {
        $container = new ContainerBuilder;
        $extension = new EntityTraitsExtension;
        $extension->load([$config], $container);

        return $container;
    }
}

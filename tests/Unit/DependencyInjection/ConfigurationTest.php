<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\DependencyInjection;

use Danilovl\EntityTraitsBundle\DependencyInjection\Configuration;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;

final class ConfigurationTest extends TestCase
{
    public function testEmptyConfigUsesDefaults(): void
    {
        $processed = $this->process([]);

        self::assertSame('int', $processed['identity']['default_strategy']);
        self::assertTrue($processed['timestampable']['enabled']);
        self::assertSame('UTC', $processed['timestampable']['timezone']);
        self::assertFalse($processed['blameable']['enabled']);
        self::assertNull($processed['blameable']['user_class']);
        self::assertFalse($processed['blameable']['use_username_string']);
        self::assertSame('int', $processed['identity']['default_strategy']);
        self::assertSame('UTC', $processed['timestampable']['timezone']);
        self::assertTrue($processed['sluggable']['enabled']);
        self::assertSame('name', $processed['sluggable']['fallback_field']);
        self::assertTrue($processed['soft_delete']['enabled']);
        self::assertTrue($processed['soft_delete']['filter_auto_enable']);
        self::assertSame(500, $processed['request_context']['user_agent_max_length']);
        self::assertSame(0, $processed['last_login_at']['throttle_seconds']);
        self::assertTrue($processed['tags']['lowercase']);
    }

    public function testIdentityStrategyAcceptsKnownValues(): void
    {
        foreach (['int', 'uuid', 'ulid'] as $strategy) {
            $processed = $this->process([['identity' => ['default_strategy' => $strategy]]]);
            self::assertSame($strategy, $processed['identity']['default_strategy']);
        }
    }

    public function testIdentityStrategyRejectsUnknownValue(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->process([['identity' => ['default_strategy' => 'snowflake']]]);
    }

    public function testCustomBlameableConfig(): void
    {
        $configs = [[
            'blameable' => [
                'enabled' => true,
                'user_class' => 'App\\Entity\\User',
            ],
        ]];
        $processed = $this->process($configs);

        self::assertTrue($processed['blameable']['enabled']);
        self::assertSame('App\\Entity\\User', $processed['blameable']['user_class']);
    }

    public function testCustomSluggableFallbackField(): void
    {
        $processed = $this->process([['sluggable' => ['fallback_field' => 'title']]]);

        self::assertSame('title', $processed['sluggable']['fallback_field']);
    }

    /**
     * @param array<int, array<string, mixed>> $configs
     */
    private function process(array $configs): array
    {
        return (new Processor)->processConfiguration(new Configuration, $configs);
    }
}

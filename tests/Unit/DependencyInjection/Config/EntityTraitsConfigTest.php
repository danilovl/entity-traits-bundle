<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\DependencyInjection\Config;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class EntityTraitsConfigTest extends TestCase
{
    public function testStoresAllFields(): void
    {
        $config = new EntityTraitsConfig(
            blameableUserClass: 'App\\Entity\\User',
            sluggableFallbackField: 'title',
            userAgentMaxLength: 250,
            lastLoginAtThrottleSeconds: 60,
            tagsNormalizationLowercase: false,
        );

        self::assertSame('App\\Entity\\User', $config->blameableUserClass);
        self::assertSame('title', $config->sluggableFallbackField);
        self::assertSame(250, $config->userAgentMaxLength);
        self::assertSame(60, $config->lastLoginAtThrottleSeconds);
        self::assertFalse($config->tagsNormalizationLowercase);
    }

    public function testIsReadonly(): void
    {
        $reflection = new ReflectionClass(EntityTraitsConfig::class);

        self::assertTrue($reflection->isReadOnly());
    }
}

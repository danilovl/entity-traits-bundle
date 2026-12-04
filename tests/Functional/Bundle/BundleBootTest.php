<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\Bundle;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\Tests\Functional\AbstractFunctionalTestCase;

final class BundleBootTest extends AbstractFunctionalTestCase
{
    public function testKernelBootsWithDefaultConfig(): void
    {
        $container = self::bootBundleKernel();

        self::assertTrue($container->has(EntityTraitsConfig::class));
    }

    public function testEntityTraitsConfigCarriesDefaults(): void
    {
        $container = self::bootBundleKernel();

        /** @var EntityTraitsConfig $config */
        $config = $container->get(EntityTraitsConfig::class);

        self::assertSame('', $config->blameableUserClass);
        self::assertFalse($config->blameableUseUsernameString);
        self::assertSame('name', $config->sluggableFallbackField);
    }

    public function testConfigCarriesCustomValues(): void
    {
        $bundleConfig = [
            'blameable' => [
                'enabled' => true,
                'user_class' => 'App\\Entity\\User',
                'use_username_string' => true,
            ],
            'sluggable' => [
                'fallback_field' => 'title',
            ],
        ];
        $container = self::bootBundleKernel($bundleConfig);

        /** @var EntityTraitsConfig $config */
        $config = $container->get(EntityTraitsConfig::class);

        self::assertSame('App\\Entity\\User', $config->blameableUserClass);
        self::assertTrue($config->blameableUseUsernameString);
        self::assertSame('title', $config->sluggableFallbackField);
    }

    // Note: invalid-config rejection is covered by the unit-level
    // Tests\Unit\DependencyInjection\ConfigurationTest, which is faster and
    // doesn't risk leaving the static kernel in a half-built state across tests.
}

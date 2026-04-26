<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional;

use Danilovl\EntityTraitsBundle\Tests\Functional\Kernel\TestKernel;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Throwable;

abstract class AbstractFunctionalTestCase extends KernelTestCase
{
    /**
     * @param array<string, mixed> $bundleConfig
     */
    protected static function bootBundleKernel(array $bundleConfig = []): ContainerInterface
    {
        self::resetKernelState();

        $kernel = new TestKernel('test', true, $bundleConfig);
        $kernel->boot();

        static::$kernel = $kernel;
        static::$booted = true;

        $container = $kernel->getContainer();

        if ($container->has('test.service_container')) {
            $testContainer = $container->get('test.service_container');
            if ($testContainer instanceof ContainerInterface) {
                return $testContainer;
            }
        }

        return $container;
    }

    protected function tearDown(): void
    {
        self::resetKernelState();
        restore_exception_handler();

        parent::tearDown();
    }

    public static function tearDownAfterClass(): void
    {
        self::resetKernelState();
        parent::tearDownAfterClass();
    }

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    /**
     * Force-shuts down any kernel left in static state. Catches and ignores any
     * shutdown exceptions because a kernel may have failed during boot and is in
     * a half-built state.
     */
    private static function resetKernelState(): void
    {
        if (isset(static::$kernel)) {
            try {
                static::$kernel->shutdown();
            } catch (Throwable) {
                // ignore — kernel may be partially built
            }
            static::$kernel = null;
        }
        static::$booted = false;
    }
}

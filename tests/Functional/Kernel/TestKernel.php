<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\Kernel;

use Danilovl\EntityTraitsBundle\EntityTraitsBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;

/**
 * Minimal kernel used by tests/Functional. Boots only FrameworkBundle and
 * EntityTraitsBundle. The bundle's configuration is supplied per-test via the
 * `bundleConfig` constructor argument so different scenarios can flip flags.
 *
 * `framework.test = true` activates the test service container, so private
 * services can be fetched via static::getContainer() in KernelTestCase.
 */
final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    /**
     * @param array<string, mixed> $bundleConfig
     */
    public function __construct(
        string $environment,
        bool $debug,
        private readonly array $bundleConfig = [],
    ) {
        parent::__construct($environment, $debug);
    }

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle;
        yield new EntityTraitsBundle;
    }

    protected function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new class() implements CompilerPassInterface {
            public function process(ContainerBuilder $container): void
            {
                foreach ($container->getDefinitions() as $id => $definition) {
                    if (str_starts_with($id, 'Danilovl\\EntityTraitsBundle\\')) {
                        $definition->setPublic(true);

                        if (str_contains($id, '\\Filter\\')) {
                            $definition->setAutowired(false);
                        }
                    }
                }

                // FrameworkBundle wires kernel.trusted_proxies/headers from
                // SYMFONY_TRUSTED_* env vars. In the in-memory compiled
                // ContainerBuilder those remain as raw placeholder strings instead
                // of resolved runtime values, causing boot() to throw
                // InvalidArgumentException. Tests need no trusted-proxy support.
                foreach (['kernel.trusted_proxies', 'kernel.trusted_headers'] as $param) {
                    $hasParameter = $container->hasParameter($param);
                    if ($hasParameter) {
                        $container->setParameter($param, null);
                    }
                }
            }
        });
    }

    public function getCacheDir(): string
    {
        return sys_get_temp_dir() . '/entity-traits-bundle/' . $this->getCacheKey() . '/cache';
    }

    public function getLogDir(): string
    {
        return sys_get_temp_dir() . '/entity-traits-bundle/' . $this->getCacheKey() . '/log';
    }

    protected function configureContainer(ContainerConfigurator $configurator): void
    {
        $frameworkConfig = [
            'test' => true,
            'http_method_override' => false,
            'handle_all_throwables' => true,
            'php_errors' => ['log' => true],
            'router' => ['utf8' => true],
            'secret' => 'test',
            'validation' => ['email_validation_mode' => 'html5'],
        ];
        $configurator->extension('framework', $frameworkConfig);

        $configurator->extension('danilovl_entity_traits', $this->bundleConfig);
    }

    /**
     * Compile the container in-memory and skip PhpDumper entirely.
     *
     * PhpDumper calls ContainerBuilder::getReflectionClass() for every service,
     * which triggers class_exists() → autoload of ServicesResetter.php.
     * ServicesResetter.php uses PHP 8.4 syntax (new Foo()->method()) that PHP 8.3
     * cannot parse, causing a ParseError before any test runs.
     *
     * Bypassing the dump avoids that parse entirely; the compiled ContainerBuilder
     * is a fully functional container for test purposes.
     */
    protected function initializeContainer(): void
    {
        $container = $this->buildContainer();
        $container->compile();
        $container->set('kernel', $this);
        $this->container = $container;
    }

    private function getCacheKey(): string
    {
        return md5(serialize($this->bundleConfig)) . '_' . $this->environment;
    }
}

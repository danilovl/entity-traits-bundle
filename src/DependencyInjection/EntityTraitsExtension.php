<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\DependencyInjection;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\Doctrine\Filter\SoftDeleteFilter;
use Danilovl\EntityTraitsBundle\EventListener\{
    BlameableListener,
    SluggableListener,
    SoftDeletableListener,
    TimestampableListener
};
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\{
    Extension,
    PrependExtensionInterface
};
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class EntityTraitsExtension extends Extension implements PrependExtensionInterface
{
    final public const string ALIAS = 'danilovl_entity_traits';

    public function prepend(ContainerBuilder $container): void
    {
        $hasExtension = $container->hasExtension('doctrine');
        if (!$hasExtension) {
            return;
        }

        $rawConfigs = $container->getExtensionConfig(self::ALIAS);
        $config = $this->processConfiguration(new Configuration, $rawConfigs);

        if (!$config['soft_delete']['filter_auto_enable']) {
            return;
        }

        $container->prependExtensionConfig('doctrine', [
            'orm' => [
                'filters' => [
                    'soft_delete' => [
                        'class' => SoftDeleteFilter::class,
                        'enabled' => true,
                    ],
                ],
            ],
        ]);
    }

    /**
     * @param array<int, array<string, mixed>> $configs
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration;
        $config = $this->processConfiguration($configuration, $configs);

        $configDirectory = dirname(__DIR__) . '/Resources/config';
        $loader = new PhpFileLoader(
            $container,
            new FileLocator($configDirectory)
        );
        $loader->load('services.php');

        $container->register(EntityTraitsConfig::class)
            ->setPublic(true)
            ->setArguments([
                $config['blameable']['user_class'] ?? '',
                $config['sluggable']['fallback_field'],
                $config['request_context']['user_agent_max_length'],
                $config['last_login_at']['throttle_seconds'],
                $config['tags']['lowercase'],
                $config['blameable']['use_username_string'],
                $config['identity']['default_strategy'],
                $config['timestampable']['timezone'],
            ]);

        if (!$config['timestampable']['enabled']) {
            $container->removeDefinition(TimestampableListener::class);
        }

        if (!$config['blameable']['enabled']) {
            $container->removeDefinition(BlameableListener::class);
        }

        if (!$config['sluggable']['enabled']) {
            $container->removeDefinition(SluggableListener::class);
        }

        if (!$config['soft_delete']['enabled']) {
            $container->removeDefinition(SoftDeletableListener::class);
        }
    }

    public function getAlias(): string
    {
        return self::ALIAS;
    }
}

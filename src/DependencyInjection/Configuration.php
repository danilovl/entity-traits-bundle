<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder(EntityTraitsExtension::ALIAS);
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->arrayNode('identity')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->enumNode('default_strategy')
                            ->values(['int', 'uuid', 'ulid'])
                            ->defaultValue('int')
                            ->info('Default identity strategy across the application.')
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('timestampable')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')->defaultTrue()->end()
                        ->scalarNode('timezone')->defaultValue('UTC')->end()
                    ->end()
                ->end()
                ->arrayNode('blameable')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')->defaultFalse()->end()
                        ->scalarNode('user_class')
                            ->defaultNull()
                            ->info('FQCN of the user entity used by Blameable. Required when enabled=true.')
                        ->end()
                        ->booleanNode('use_username_string')
                            ->defaultFalse()
                            ->info('Store the username string instead of the User object when blaming.')
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('sluggable')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')->defaultTrue()->end()
                        ->scalarNode('fallback_field')->defaultValue('name')->end()
                    ->end()
                ->end()
                ->arrayNode('soft_delete')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('enabled')->defaultTrue()->end()
                        ->booleanNode('filter_auto_enable')->defaultTrue()->end()
                    ->end()
                ->end()
                ->arrayNode('request_context')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->integerNode('user_agent_max_length')
                            ->defaultValue(500)
                            ->min(1)
                            ->info('Maximum stored length of the User-Agent header.')
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('last_login_at')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->integerNode('throttle_seconds')
                            ->defaultValue(0)
                            ->min(0)
                            ->info('Skip update if previous lastLoginAt is younger than this. 0 disables throttling.')
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('tags')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('lowercase')
                            ->defaultTrue()
                            ->info('Lowercase tags during normalization. Disable to preserve original case.')
                        ->end()
                    ->end()
                ->end()
            ->end();

        return $treeBuilder;
    }
}

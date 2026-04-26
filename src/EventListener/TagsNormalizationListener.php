<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Contract\Optional\Misc\TagsAwareInterface as TagsAwareOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Misc\TagsAwareInterface as TagsAwareRequired;
use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use Error;

/**
 * Normalizes the `tags` array (trim + optional lowercase + dedupe + drop empty)
 * on prePersist/preUpdate for entities using TagsTrait.
 */
final readonly class TagsNormalizationListener
{
    private bool $lowercase;

    public function __construct(EntityTraitsConfig $config)
    {
        $this->lowercase = $config->tagsNormalizationLowercase;
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function prePersist(LifecycleEventArgs $args): void
    {
        $this->normalize($args->getObject());
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function preUpdate(LifecycleEventArgs $args): void
    {
        $this->normalize($args->getObject());
    }

    private function normalize(object $entity): void
    {
        if (!$entity instanceof TagsAwareOptional && !$entity instanceof TagsAwareRequired) {
            return;
        }

        try {
            $tags = $entity->getTags();
        } catch (Error) {
            return;
        }

        if ($tags === null) {
            return;
        }

        $clean = [];
        foreach ($tags as $tag) {
            $trimmed = mb_trim($tag);
            $normalized = $this->lowercase ? mb_strtolower($trimmed) : $trimmed;
            if ($normalized === '') {
                continue;
            }

            $clean[$normalized] = true;
        }

        $entity->setTags(array_keys($clean));
    }
}

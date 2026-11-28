<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\PublishedAtAwareInterface as PublishedAtAwareOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Timestampable\PublishedAtAwareInterface as PublishedAtAwareRequired;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Query\Filter\SQLFilter;

/**
 * Restricts queries on PublishedAtAware entities to rows where
 * `published_at <= NOW()`. NULL published_at means unpublished.
 */
final class PublishedFilter extends SQLFilter
{
    public function addFilterConstraint(ClassMetadata $targetEntity, string $targetTableAlias): string
    {
        $reflection = $targetEntity->getReflectionClass();
        $implementsInterface = $reflection->implementsInterface(PublishedAtAwareOptional::class);
        $implementsRequiredInterface = $reflection->implementsInterface(PublishedAtAwareRequired::class);

        if (
            !$implementsInterface
            && !$implementsRequiredInterface
        ) {
            return '';
        }

        return sprintf(
            '(%1$s.published_at IS NOT NULL AND %1$s.published_at <= CURRENT_TIMESTAMP)',
            $targetTableAlias,
        );
    }
}

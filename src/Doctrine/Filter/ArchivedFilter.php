<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\ArchivedAtAwareInterface as ArchivedAtAwareOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Timestampable\ArchivedAtAwareInterface as ArchivedAtAwareRequired;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Query\Filter\SQLFilter;

/**
 * Hides ArchivedAtAware entities that have a non-null `archived_at`.
 */
final class ArchivedFilter extends SQLFilter
{
    public function addFilterConstraint(ClassMetadata $targetEntity, string $targetTableAlias): string
    {
        $reflection = $targetEntity->getReflectionClass();
        $implementsInterface = $reflection->implementsInterface(ArchivedAtAwareOptional::class);
        $implementsRequiredInterface = $reflection->implementsInterface(ArchivedAtAwareRequired::class);

        if (
            !$implementsInterface
            && !$implementsRequiredInterface
        ) {
            return '';
        }

        return sprintf('%s.archived_at IS NULL', $targetTableAlias);
    }
}

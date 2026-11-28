<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Contract\Optional\Status\ActiveAwareInterface as ActiveAwareOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Status\ActiveAwareInterface as ActiveAwareRequired;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Query\Filter\SQLFilter;

/**
 * Hides ActiveAware entities where `active = false`.
 */
final class ActiveFilter extends SQLFilter
{
    public function addFilterConstraint(ClassMetadata $targetEntity, string $targetTableAlias): string
    {
        $reflection = $targetEntity->getReflectionClass();
        $implementsInterface = $reflection->implementsInterface(ActiveAwareOptional::class);
        $implementsRequiredInterface = $reflection->implementsInterface(ActiveAwareRequired::class);

        if (
            !$implementsInterface
            && !$implementsRequiredInterface
        ) {
            return '';
        }

        return sprintf('%s.active = TRUE', $targetTableAlias);
    }
}

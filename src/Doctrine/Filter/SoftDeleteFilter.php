<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Doctrine\Filter;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\SoftDeletableInterface as SoftDeletableOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Timestampable\SoftDeletableInterface as SoftDeletableRequired;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Query\Filter\SQLFilter;

final class SoftDeleteFilter extends SQLFilter
{
    public function addFilterConstraint(ClassMetadata $targetEntity, string $targetTableAlias): string
    {
        $reflection = $targetEntity->getReflectionClass();

        if (
            !$reflection->implementsInterface(SoftDeletableOptional::class)
            && !$reflection->implementsInterface(SoftDeletableRequired::class)
        ) {
            return '';
        }

        return sprintf('%s.deleted_at IS NULL', $targetTableAlias);
    }
}

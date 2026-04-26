<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Audit;

interface UpdatedByAwareInterface
{
    public function getUpdatedBy(): object;

    public function setUpdatedBy(object $updatedBy): static;
}

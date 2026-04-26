<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Audit;

interface DeletedByAwareInterface
{
    public function getDeletedBy(): object;

    public function setDeletedBy(object $deletedBy): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface DeletedByAwareInterface
{
    public function getDeletedBy(): ?object;

    public function setDeletedBy(?object $deletedBy): static;
}

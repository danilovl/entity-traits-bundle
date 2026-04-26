<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface UpdatedByAwareInterface
{
    public function getUpdatedBy(): ?object;

    public function setUpdatedBy(?object $updatedBy): static;
}

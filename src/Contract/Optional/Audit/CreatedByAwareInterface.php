<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface CreatedByAwareInterface
{
    public function getCreatedBy(): ?object;

    public function setCreatedBy(?object $createdBy): static;
}

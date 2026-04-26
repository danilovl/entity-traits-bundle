<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface CreatedByStringAwareInterface
{
    public function getCreatedBy(): ?string;

    public function setCreatedBy(?string $createdBy): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface UpdatedByStringAwareInterface
{
    public function getUpdatedBy(): ?string;

    public function setUpdatedBy(?string $updatedBy): static;
}

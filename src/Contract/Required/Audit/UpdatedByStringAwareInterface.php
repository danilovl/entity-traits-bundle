<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Audit;

interface UpdatedByStringAwareInterface
{
    public function getUpdatedBy(): string;

    public function setUpdatedBy(string $updatedBy): static;
}

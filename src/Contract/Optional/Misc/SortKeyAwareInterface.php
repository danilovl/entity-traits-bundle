<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Misc;

interface SortKeyAwareInterface
{
    public function getSortKey(): ?string;

    public function setSortKey(?string $sortKey): static;
}

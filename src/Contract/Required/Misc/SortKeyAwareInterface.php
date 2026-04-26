<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface SortKeyAwareInterface
{
    public function getSortKey(): string;

    public function setSortKey(string $sortKey): static;
}

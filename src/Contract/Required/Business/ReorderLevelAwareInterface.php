<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Business;

interface ReorderLevelAwareInterface
{
    public function getReorderLevel(): int;

    public function setReorderLevel(int $reorderLevel): static;
}

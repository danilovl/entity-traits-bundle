<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Status;

interface LockedAwareInterface
{
    public function isLocked(): bool;

    public function setLocked(bool $locked): static;
}

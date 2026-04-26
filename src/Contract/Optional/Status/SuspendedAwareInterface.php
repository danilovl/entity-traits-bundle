<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface SuspendedAwareInterface
{
    public function isSuspended(): ?bool;

    public function setSuspended(?bool $suspended): static;
}

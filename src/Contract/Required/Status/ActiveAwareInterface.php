<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Status;

interface ActiveAwareInterface
{
    public function isActive(): bool;

    public function setActive(bool $active): static;
}

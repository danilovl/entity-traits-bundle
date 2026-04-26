<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Security;

use DateTimeImmutable;

interface LockedUntilAwareInterface
{
    public function getLockedUntil(): DateTimeImmutable;

    public function setLockedUntil(DateTimeImmutable $lockedUntil): static;

    public function isCurrentlyLocked(): bool;
}

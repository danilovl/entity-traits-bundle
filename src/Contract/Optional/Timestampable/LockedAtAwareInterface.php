<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface LockedAtAwareInterface
{
    public function getLockedAt(): ?DateTimeImmutable;

    public function setLockedAt(?DateTimeImmutable $lockedAt): static;

    public function isLocked(): bool;

    public function lock(): static;

    public function unlock(): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Integration;

use DateTimeImmutable;

interface SyncedAtAwareInterface
{
    public function getSyncedAt(): ?DateTimeImmutable;

    public function setSyncedAt(?DateTimeImmutable $syncedAt): static;
}

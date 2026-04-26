<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface SuspendedAtAwareInterface
{
    public function getSuspendedAt(): ?DateTimeImmutable;

    public function setSuspendedAt(?DateTimeImmutable $suspendedAt): static;
}

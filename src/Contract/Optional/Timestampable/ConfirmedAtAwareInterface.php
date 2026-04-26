<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface ConfirmedAtAwareInterface
{
    public function getConfirmedAt(): ?DateTimeImmutable;

    public function setConfirmedAt(?DateTimeImmutable $confirmedAt): static;

    public function isConfirmed(): bool;

    public function confirm(): static;
}

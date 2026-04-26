<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface ScheduledAtAwareInterface
{
    public function getScheduledAt(): ?DateTimeImmutable;

    public function setScheduledAt(?DateTimeImmutable $scheduledAt): static;
}

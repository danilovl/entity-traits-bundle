<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface CompletedAtAwareInterface
{
    public function getCompletedAt(): ?DateTimeImmutable;

    public function setCompletedAt(?DateTimeImmutable $completedAt): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface RejectedAtAwareInterface
{
    public function getRejectedAt(): ?DateTimeImmutable;

    public function setRejectedAt(?DateTimeImmutable $rejectedAt): static;
}

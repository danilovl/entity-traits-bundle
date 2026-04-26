<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface UnsubscribedAtAwareInterface
{
    public function getUnsubscribedAt(): ?DateTimeImmutable;

    public function setUnsubscribedAt(?DateTimeImmutable $unsubscribedAt): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface SubscribedAtAwareInterface
{
    public function getSubscribedAt(): ?DateTimeImmutable;

    public function setSubscribedAt(?DateTimeImmutable $subscribedAt): static;
}

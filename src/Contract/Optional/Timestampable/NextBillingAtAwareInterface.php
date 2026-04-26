<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface NextBillingAtAwareInterface
{
    public function getNextBillingAt(): ?DateTimeImmutable;

    public function setNextBillingAt(?DateTimeImmutable $nextBillingAt): static;
}

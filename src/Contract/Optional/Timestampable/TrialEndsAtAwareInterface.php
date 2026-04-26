<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface TrialEndsAtAwareInterface
{
    public function getTrialEndsAt(): ?DateTimeImmutable;

    public function setTrialEndsAt(?DateTimeImmutable $trialEndsAt): static;
}

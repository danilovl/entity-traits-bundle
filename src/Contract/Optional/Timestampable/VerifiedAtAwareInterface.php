<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface VerifiedAtAwareInterface
{
    public function getVerifiedAt(): ?DateTimeImmutable;

    public function setVerifiedAt(?DateTimeImmutable $verifiedAt): static;
}

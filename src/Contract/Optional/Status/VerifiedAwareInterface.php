<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface VerifiedAwareInterface
{
    public function isVerified(): ?bool;

    public function setVerified(?bool $verified): static;
}

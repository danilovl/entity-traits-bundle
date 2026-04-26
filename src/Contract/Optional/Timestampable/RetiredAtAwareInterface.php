<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface RetiredAtAwareInterface
{
    public function getRetiredAt(): ?DateTimeImmutable;

    public function setRetiredAt(?DateTimeImmutable $retiredAt): static;
}

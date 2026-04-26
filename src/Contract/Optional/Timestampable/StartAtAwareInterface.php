<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface StartAtAwareInterface
{
    public function getStartAt(): ?DateTimeImmutable;

    public function setStartAt(?DateTimeImmutable $startAt): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface EndAtAwareInterface
{
    public function getEndAt(): ?DateTimeImmutable;

    public function setEndAt(?DateTimeImmutable $endAt): static;
}

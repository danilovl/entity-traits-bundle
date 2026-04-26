<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface CreatedAtAwareInterface
{
    public function getCreatedAt(): DateTimeImmutable;

    public function setCreatedAt(DateTimeImmutable $createdAt): static;
}

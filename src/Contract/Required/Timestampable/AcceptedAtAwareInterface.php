<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface AcceptedAtAwareInterface
{
    public function getAcceptedAt(): DateTimeImmutable;

    public function setAcceptedAt(DateTimeImmutable $acceptedAt): static;
}

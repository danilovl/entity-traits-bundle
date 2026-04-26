<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface SentAtAwareInterface
{
    public function getSentAt(): DateTimeImmutable;

    public function setSentAt(DateTimeImmutable $sentAt): static;
}

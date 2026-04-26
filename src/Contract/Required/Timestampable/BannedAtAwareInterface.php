<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface BannedAtAwareInterface
{
    public function getBannedAt(): DateTimeImmutable;

    public function setBannedAt(DateTimeImmutable $bannedAt): static;
}

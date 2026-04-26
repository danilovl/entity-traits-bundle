<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface FailedAtAwareInterface
{
    public function getFailedAt(): DateTimeImmutable;

    public function setFailedAt(DateTimeImmutable $failedAt): static;
}

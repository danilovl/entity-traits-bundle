<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface RetiredAtAwareInterface
{
    public function getRetiredAt(): DateTimeImmutable;

    public function setRetiredAt(DateTimeImmutable $retiredAt): static;
}

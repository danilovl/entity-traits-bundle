<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface LastLoginAtAwareInterface
{
    public function getLastLoginAt(): DateTimeImmutable;

    public function setLastLoginAt(DateTimeImmutable $lastLoginAt): static;
}

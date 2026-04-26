<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Status;

interface BannedAwareInterface
{
    public function isBanned(): bool;

    public function setBanned(bool $banned): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Status;

interface SpamAwareInterface
{
    public function isSpam(): bool;

    public function setSpam(bool $spam): static;
}

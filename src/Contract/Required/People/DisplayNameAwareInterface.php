<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface DisplayNameAwareInterface
{
    public function getDisplayName(): string;

    public function setDisplayName(string $displayName): static;
}

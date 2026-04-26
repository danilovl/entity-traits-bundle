<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface DisplayNameAwareInterface
{
    public function getDisplayName(): ?string;

    public function setDisplayName(?string $displayName): static;
}

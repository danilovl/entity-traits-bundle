<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Misc;

interface IconAwareInterface
{
    public function getIcon(): ?string;

    public function setIcon(?string $icon): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface ColorAwareInterface
{
    public function getColor(): string;

    public function setColor(string $color): static;
}

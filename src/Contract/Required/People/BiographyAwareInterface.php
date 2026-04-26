<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface BiographyAwareInterface
{
    public function getBiography(): string;

    public function setBiography(string $biography): static;
}

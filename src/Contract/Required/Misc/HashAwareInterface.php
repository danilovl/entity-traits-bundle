<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface HashAwareInterface
{
    public function getHash(): string;

    public function setHash(string $hash): static;
}

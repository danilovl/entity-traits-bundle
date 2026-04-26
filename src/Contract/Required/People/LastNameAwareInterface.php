<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface LastNameAwareInterface
{
    public function getLastName(): string;

    public function setLastName(string $lastName): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface MiddleNameAwareInterface
{
    public function getMiddleName(): string;

    public function setMiddleName(string $middleName): static;
}

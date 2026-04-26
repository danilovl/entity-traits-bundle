<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface FirstNameAwareInterface
{
    public function getFirstName(): string;

    public function setFirstName(string $firstName): static;
}

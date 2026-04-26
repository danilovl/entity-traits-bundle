<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface FirstNameAwareInterface
{
    public function getFirstName(): ?string;

    public function setFirstName(?string $firstName): static;
}

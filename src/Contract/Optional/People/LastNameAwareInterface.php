<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface LastNameAwareInterface
{
    public function getLastName(): ?string;

    public function setLastName(?string $lastName): static;
}

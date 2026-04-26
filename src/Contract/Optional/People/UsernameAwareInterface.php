<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface UsernameAwareInterface
{
    public function getUsername(): ?string;

    public function setUsername(?string $username): static;
}

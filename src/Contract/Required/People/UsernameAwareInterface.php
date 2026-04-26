<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface UsernameAwareInterface
{
    public function getUsername(): string;

    public function setUsername(string $username): static;
}

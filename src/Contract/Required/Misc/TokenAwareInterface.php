<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface TokenAwareInterface
{
    public function getToken(): string;

    public function setToken(string $token): static;
}

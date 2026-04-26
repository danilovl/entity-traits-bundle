<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Security;

interface RememberTokenAwareInterface
{
    public function getRememberToken(): string;

    public function setRememberToken(string $rememberToken): static;
}

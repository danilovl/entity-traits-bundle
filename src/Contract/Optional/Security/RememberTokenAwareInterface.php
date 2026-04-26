<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Security;

interface RememberTokenAwareInterface
{
    public function getRememberToken(): ?string;

    public function setRememberToken(?string $rememberToken): static;
}

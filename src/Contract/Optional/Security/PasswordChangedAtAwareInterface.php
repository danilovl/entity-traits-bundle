<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Security;

use DateTimeImmutable;

interface PasswordChangedAtAwareInterface
{
    public function getPasswordChangedAt(): ?DateTimeImmutable;

    public function setPasswordChangedAt(?DateTimeImmutable $passwordChangedAt): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Security;

use DateTimeImmutable;

interface PasswordChangedAtAwareInterface
{
    public function getPasswordChangedAt(): DateTimeImmutable;

    public function setPasswordChangedAt(DateTimeImmutable $passwordChangedAt): static;
}

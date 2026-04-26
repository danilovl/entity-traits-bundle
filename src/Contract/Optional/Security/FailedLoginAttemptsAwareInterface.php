<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Security;

use DateTimeImmutable;

interface FailedLoginAttemptsAwareInterface
{
    public function getFailedLoginAttempts(): int;

    public function setFailedLoginAttempts(int $failedLoginAttempts): static;

    public function getLastFailedLoginAt(): ?DateTimeImmutable;

    public function setLastFailedLoginAt(?DateTimeImmutable $lastFailedLoginAt): static;

    public function incrementFailedLoginAttempts(): static;

    public function resetFailedLoginAttempts(): static;
}

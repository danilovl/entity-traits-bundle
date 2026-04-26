<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

use DateTimeImmutable;

interface EmailConfirmableInterface
{
    public function getEmail(): ?string;

    public function setEmail(?string $email): static;

    public function getEmailConfirmedAt(): ?DateTimeImmutable;

    public function setEmailConfirmedAt(?DateTimeImmutable $emailConfirmedAt): static;

    public function isEmailConfirmed(): bool;

    public function confirmEmail(): static;
}

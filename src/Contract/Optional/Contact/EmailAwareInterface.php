<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

interface EmailAwareInterface
{
    public function getEmail(): ?string;

    public function setEmail(?string $email): static;
}

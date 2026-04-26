<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Contact;

interface EmailAwareInterface
{
    public function getEmail(): string;

    public function setEmail(string $email): static;
}

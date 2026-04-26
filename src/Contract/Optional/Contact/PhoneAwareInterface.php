<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

interface PhoneAwareInterface
{
    public function getPhone(): ?string;

    public function setPhone(?string $phone): static;
}

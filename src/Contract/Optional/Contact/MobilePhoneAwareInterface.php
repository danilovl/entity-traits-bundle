<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

interface MobilePhoneAwareInterface
{
    public function getMobilePhone(): ?string;

    public function setMobilePhone(?string $mobilePhone): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

interface SecondaryEmailAwareInterface
{
    public function getSecondaryEmail(): ?string;

    public function setSecondaryEmail(?string $secondaryEmail): static;
}

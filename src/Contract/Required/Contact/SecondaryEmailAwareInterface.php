<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Contact;

interface SecondaryEmailAwareInterface
{
    public function getSecondaryEmail(): string;

    public function setSecondaryEmail(string $secondaryEmail): static;
}

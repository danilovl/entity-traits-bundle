<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Geolocation;

interface PostalCodeAwareInterface
{
    public function getPostalCode(): string;

    public function setPostalCode(string $postalCode): static;
}

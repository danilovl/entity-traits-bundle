<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Geolocation;

interface PostalCodeAwareInterface
{
    public function getPostalCode(): ?string;

    public function setPostalCode(?string $postalCode): static;
}

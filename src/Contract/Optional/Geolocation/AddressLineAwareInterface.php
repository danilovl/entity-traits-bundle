<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Geolocation;

interface AddressLineAwareInterface
{
    public function getAddressLine1(): ?string;

    public function setAddressLine1(?string $addressLine1): static;

    public function getAddressLine2(): ?string;

    public function setAddressLine2(?string $addressLine2): static;
}

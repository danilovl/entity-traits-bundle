<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

interface AddressAwareInterface
{
    public function getStreet(): ?string;

    public function setStreet(?string $street): static;

    public function getCity(): ?string;

    public function setCity(?string $city): static;

    public function getPostalCode(): ?string;

    public function setPostalCode(?string $postalCode): static;

    public function getCountry(): ?string;

    public function setCountry(?string $country): static;

    public function getFormattedAddress(): string;
}

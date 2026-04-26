<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Contact;

use Doctrine\ORM\Mapping as ORM;

trait AddressTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $street;

    #[ORM\Column(length: 100, nullable: false)]
    protected string $city;

    #[ORM\Column(length: 20, nullable: false)]
    protected string $postalCode;

    #[ORM\Column(length: 2, nullable: false)]
    protected string $country;

    public function getStreet(): string
    {
        return $this->street;
    }

    public function setStreet(string $street): static
    {
        $this->street = $street;

        return $this;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getFormattedAddress(): string
    {
        $parts = array_filter([
            $this->street,
            $this->postalCode !== null && $this->city !== null
                ? sprintf('%s %s', $this->postalCode, $this->city)
                : ($this->postalCode ?? $this->city),
            $this->country,
        ], static fn (?string $v): bool => $v !== null && $v !== '');

        return implode(', ', $parts);
    }
}

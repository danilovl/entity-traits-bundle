<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Contact;

use Doctrine\ORM\Mapping as ORM;

trait StreetAddressTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $street = null;

    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $city = null;

    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $state = null;

    #[ORM\Column(length: 20, nullable: true)]
    protected ?string $postalCode = null;

    #[ORM\Column(length: 2, nullable: true)]
    protected ?string $country = null;

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): static
    {
        $this->street = $street;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(?string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

        return $this;
    }
}

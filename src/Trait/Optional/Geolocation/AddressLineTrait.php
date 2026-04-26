<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Geolocation;

use Doctrine\ORM\Mapping as ORM;

trait AddressLineTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $addressLine1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $addressLine2 = null;

    public function getAddressLine1(): ?string
    {
        return $this->addressLine1;
    }

    public function setAddressLine1(?string $addressLine1): static
    {
        $this->addressLine1 = $addressLine1;

        return $this;
    }

    public function getAddressLine2(): ?string
    {
        return $this->addressLine2;
    }

    public function setAddressLine2(?string $addressLine2): static
    {
        $this->addressLine2 = $addressLine2;

        return $this;
    }
}

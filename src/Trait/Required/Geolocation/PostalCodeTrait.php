<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Geolocation;

use Doctrine\ORM\Mapping as ORM;

trait PostalCodeTrait
{
    #[ORM\Column(length: 20, nullable: false)]
    protected string $postalCode;

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }
}

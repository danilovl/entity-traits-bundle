<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Geographic;

use Doctrine\ORM\Mapping as ORM;

trait CountryTrait
{
    #[ORM\Column(length: 2, nullable: false)]
    protected string $country;

    public function getCountry(): string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;

        return $this;
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Geolocation;

use Doctrine\ORM\Mapping as ORM;

trait CityTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $city;

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }
}

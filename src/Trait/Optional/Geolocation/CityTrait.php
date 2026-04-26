<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Geolocation;

use Doctrine\ORM\Mapping as ORM;

trait CityTrait
{
    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $city = null;

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;

        return $this;
    }
}

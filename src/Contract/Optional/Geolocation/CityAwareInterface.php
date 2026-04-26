<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Geolocation;

interface CityAwareInterface
{
    public function getCity(): ?string;

    public function setCity(?string $city): static;
}

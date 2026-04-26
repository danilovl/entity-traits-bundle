<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Geolocation;

interface CityAwareInterface
{
    public function getCity(): string;

    public function setCity(string $city): static;
}

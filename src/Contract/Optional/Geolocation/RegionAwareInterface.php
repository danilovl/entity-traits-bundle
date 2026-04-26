<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Geolocation;

interface RegionAwareInterface
{
    public function getRegion(): ?string;

    public function setRegion(?string $region): static;
}

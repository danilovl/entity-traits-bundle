<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Geographic;

interface LocationAwareInterface
{
    public function getLatitude(): ?float;

    public function setLatitude(?float $latitude): static;

    public function getLongitude(): ?float;

    public function setLongitude(?float $longitude): static;

    public function hasLocation(): bool;
}

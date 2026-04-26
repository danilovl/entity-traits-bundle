<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface ManufacturerAwareInterface
{
    public function getManufacturer(): ?string;

    public function setManufacturer(?string $manufacturer): static;
}

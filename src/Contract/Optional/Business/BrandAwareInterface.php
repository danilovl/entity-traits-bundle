<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface BrandAwareInterface
{
    public function getBrand(): ?string;

    public function setBrand(?string $brand): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface SkuAwareInterface
{
    public function getSku(): ?string;

    public function setSku(?string $sku): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface CostPriceAwareInterface
{
    public function getCostPrice(): ?int;

    public function setCostPrice(?int $costPrice): static;
}

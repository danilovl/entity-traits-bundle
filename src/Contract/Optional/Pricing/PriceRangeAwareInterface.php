<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Pricing;

interface PriceRangeAwareInterface
{
    public function getPriceMin(): ?int;

    public function setPriceMin(?int $priceMin): static;

    public function getPriceMax(): ?int;

    public function setPriceMax(?int $priceMax): static;
}

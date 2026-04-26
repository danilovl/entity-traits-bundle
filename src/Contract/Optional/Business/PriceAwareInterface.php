<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface PriceAwareInterface
{
    public function getPrice(): ?int;

    public function setPrice(?int $price): static;
}

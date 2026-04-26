<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Business;

interface CompareAtPriceAwareInterface
{
    public function getCompareAtPrice(): int;

    public function setCompareAtPrice(int $compareAtPrice): static;
}

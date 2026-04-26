<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Business;

interface MaximumQuantityAwareInterface
{
    public function getMaximumQuantity(): int;

    public function setMaximumQuantity(int $maximumQuantity): static;
}

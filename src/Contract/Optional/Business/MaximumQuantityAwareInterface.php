<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface MaximumQuantityAwareInterface
{
    public function getMaximumQuantity(): ?int;

    public function setMaximumQuantity(?int $maximumQuantity): static;
}

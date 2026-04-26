<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Business;

interface MinimumQuantityAwareInterface
{
    public function getMinimumQuantity(): int;

    public function setMinimumQuantity(int $minimumQuantity): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface WeightAwareInterface
{
    public function getWeight(): ?float;

    public function setWeight(?float $weight): static;
}

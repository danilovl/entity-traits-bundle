<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface UnitAwareInterface
{
    public function getUnit(): ?string;

    public function setUnit(?string $unit): static;
}

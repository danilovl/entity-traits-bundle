<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Sorting;

interface PositionAwareInterface
{
    public function getPosition(): ?int;

    public function setPosition(?int $position): static;
}

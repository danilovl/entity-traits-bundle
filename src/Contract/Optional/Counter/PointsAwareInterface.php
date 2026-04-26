<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface PointsAwareInterface
{
    public function getPoints(): ?int;

    public function setPoints(?int $points): static;
}

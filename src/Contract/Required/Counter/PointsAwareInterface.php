<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Counter;

interface PointsAwareInterface
{
    public function getPoints(): int;

    public function setPoints(int $points): static;
}

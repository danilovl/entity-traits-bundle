<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait PointsTrait
{
    #[ORM\Column(nullable: false)]
    protected int $points = 0;

    public function getPoints(): int
    {
        return $this->points;
    }

    public function setPoints(int $points): static
    {
        $this->points = $points;

        return $this;
    }
}

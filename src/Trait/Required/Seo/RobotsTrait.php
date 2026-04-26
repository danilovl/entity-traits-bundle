<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Seo;

use Doctrine\ORM\Mapping as ORM;

trait RobotsTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $robots;

    public function getRobots(): string
    {
        return $this->robots;
    }

    public function setRobots(string $robots): static
    {
        $this->robots = $robots;

        return $this;
    }
}

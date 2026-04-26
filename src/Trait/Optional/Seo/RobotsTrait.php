<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Seo;

use Doctrine\ORM\Mapping as ORM;

trait RobotsTrait
{
    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $robots = null;

    public function getRobots(): ?string
    {
        return $this->robots;
    }

    public function setRobots(?string $robots): static
    {
        $this->robots = $robots;

        return $this;
    }
}

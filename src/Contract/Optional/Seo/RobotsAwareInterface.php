<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface RobotsAwareInterface
{
    public function getRobots(): ?string;

    public function setRobots(?string $robots): static;
}

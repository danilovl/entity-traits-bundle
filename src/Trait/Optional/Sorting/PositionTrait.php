<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Sorting;

use Doctrine\ORM\Mapping as ORM;

trait PositionTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $position = null;

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(?int $position): static
    {
        $this->position = $position;

        return $this;
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use Doctrine\ORM\Mapping as ORM;

trait DimensionsTrait
{
    #[ORM\Column(nullable: true)]
    protected ?float $width = null;

    #[ORM\Column(nullable: true)]
    protected ?float $height = null;

    #[ORM\Column(nullable: true)]
    protected ?float $depth = null;

    public function getWidth(): ?float
    {
        return $this->width;
    }

    public function setWidth(?float $width): static
    {
        $this->width = $width;

        return $this;
    }

    public function getHeight(): ?float
    {
        return $this->height;
    }

    public function setHeight(?float $height): static
    {
        $this->height = $height;

        return $this;
    }

    public function getDepth(): ?float
    {
        return $this->depth;
    }

    public function setDepth(?float $depth): static
    {
        $this->depth = $depth;

        return $this;
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Business;

use Doctrine\ORM\Mapping as ORM;

trait UnitTrait
{
    #[ORM\Column(length: 50, nullable: false)]
    protected string $unit;

    public function getUnit(): string
    {
        return $this->unit;
    }

    public function setUnit(string $unit): static
    {
        $this->unit = $unit;

        return $this;
    }
}

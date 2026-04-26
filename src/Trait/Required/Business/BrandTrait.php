<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Business;

use Doctrine\ORM\Mapping as ORM;

trait BrandTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $brand;

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): static
    {
        $this->brand = $brand;

        return $this;
    }
}

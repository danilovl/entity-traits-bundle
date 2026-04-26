<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use Doctrine\ORM\Mapping as ORM;

trait CompareAtPriceTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $compareAtPrice = null;

    public function getCompareAtPrice(): ?int
    {
        return $this->compareAtPrice;
    }

    public function setCompareAtPrice(?int $compareAtPrice): static
    {
        $this->compareAtPrice = $compareAtPrice;

        return $this;
    }
}

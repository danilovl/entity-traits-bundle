<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Business;

use Doctrine\ORM\Mapping as ORM;

trait CompareAtPriceTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $compareAtPrice = 0;

    public function getCompareAtPrice(): int
    {
        return $this->compareAtPrice;
    }

    public function setCompareAtPrice(int $compareAtPrice): static
    {
        $this->compareAtPrice = $compareAtPrice;

        return $this;
    }
}

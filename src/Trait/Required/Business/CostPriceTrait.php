<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Business;

use Doctrine\ORM\Mapping as ORM;

trait CostPriceTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $costPrice = 0;

    public function getCostPrice(): int
    {
        return $this->costPrice;
    }

    public function setCostPrice(int $costPrice): static
    {
        $this->costPrice = $costPrice;

        return $this;
    }
}

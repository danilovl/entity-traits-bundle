<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use Doctrine\ORM\Mapping as ORM;

trait CostPriceTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $costPrice = null;

    public function getCostPrice(): ?int
    {
        return $this->costPrice;
    }

    public function setCostPrice(?int $costPrice): static
    {
        $this->costPrice = $costPrice;

        return $this;
    }
}

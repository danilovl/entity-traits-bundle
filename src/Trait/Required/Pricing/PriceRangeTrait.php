<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Pricing;

use Doctrine\ORM\Mapping as ORM;

trait PriceRangeTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $priceMin = 0;

    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $priceMax = 0;

    public function getPriceMin(): int
    {
        return $this->priceMin;
    }

    public function setPriceMin(int $priceMin): static
    {
        $this->priceMin = $priceMin;

        return $this;
    }

    public function getPriceMax(): int
    {
        return $this->priceMax;
    }

    public function setPriceMax(int $priceMax): static
    {
        $this->priceMax = $priceMax;

        return $this;
    }
}

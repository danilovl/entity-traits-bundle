<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Pricing;

use Doctrine\ORM\Mapping as ORM;

trait PriceRangeTrait
{
    #[ORM\Column(nullable: true)]
    protected ?int $priceMin = null;

    #[ORM\Column(nullable: true)]
    protected ?int $priceMax = null;

    public function getPriceMin(): ?int
    {
        return $this->priceMin;
    }

    public function setPriceMin(?int $priceMin): static
    {
        $this->priceMin = $priceMin;

        return $this;
    }

    public function getPriceMax(): ?int
    {
        return $this->priceMax;
    }

    public function setPriceMax(?int $priceMax): static
    {
        $this->priceMax = $priceMax;

        return $this;
    }
}

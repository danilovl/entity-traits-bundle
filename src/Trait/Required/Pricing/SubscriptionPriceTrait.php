<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Pricing;

use Doctrine\ORM\Mapping as ORM;

trait SubscriptionPriceTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $monthlyPrice = 0;

    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $annualPrice = 0;

    public function getMonthlyPrice(): int
    {
        return $this->monthlyPrice;
    }

    public function setMonthlyPrice(int $monthlyPrice): static
    {
        $this->monthlyPrice = $monthlyPrice;

        return $this;
    }

    public function getAnnualPrice(): int
    {
        return $this->annualPrice;
    }

    public function setAnnualPrice(int $annualPrice): static
    {
        $this->annualPrice = $annualPrice;

        return $this;
    }
}

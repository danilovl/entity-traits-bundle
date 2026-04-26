<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Pricing;

use Doctrine\ORM\Mapping as ORM;

trait SubscriptionPriceTrait
{
    #[ORM\Column(nullable: true)]
    protected ?int $monthlyPrice = null;

    #[ORM\Column(nullable: true)]
    protected ?int $annualPrice = null;

    public function getMonthlyPrice(): ?int
    {
        return $this->monthlyPrice;
    }

    public function setMonthlyPrice(?int $monthlyPrice): static
    {
        $this->monthlyPrice = $monthlyPrice;

        return $this;
    }

    public function getAnnualPrice(): ?int
    {
        return $this->annualPrice;
    }

    public function setAnnualPrice(?int $annualPrice): static
    {
        $this->annualPrice = $annualPrice;

        return $this;
    }
}

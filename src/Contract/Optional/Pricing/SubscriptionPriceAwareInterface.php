<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Pricing;

interface SubscriptionPriceAwareInterface
{
    public function getMonthlyPrice(): ?int;

    public function setMonthlyPrice(?int $monthlyPrice): static;

    public function getAnnualPrice(): ?int;

    public function setAnnualPrice(?int $annualPrice): static;
}

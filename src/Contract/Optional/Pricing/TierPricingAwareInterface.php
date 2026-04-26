<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Pricing;

interface TierPricingAwareInterface
{
    /**
     * @return array<int, array<string, mixed>>|null
     */
    public function getPriceTiers(): ?array;

    /**
     * @param array<int, array<string, mixed>>|null $priceTiers
     */
    public function setPriceTiers(?array $priceTiers): static;

    /**
     * @param array<string, mixed> $tier
     */
    public function addPriceTier(array $tier): static;

    public function removePriceTier(int $index): static;
}

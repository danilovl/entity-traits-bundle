<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Pricing;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait TierPricingTrait
{
    /**
     * @var array<int, array<string, mixed>>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $priceTiers = null;

    /**
     * @return array<int, array<string, mixed>>|null
     */
    public function getPriceTiers(): ?array
    {
        return $this->priceTiers;
    }

    /**
     * @param array<int, array<string, mixed>>|null $priceTiers
     */
    public function setPriceTiers(?array $priceTiers): static
    {
        $this->priceTiers = $priceTiers;

        return $this;
    }

    /**
     * @param array<string, mixed> $tier
     */
    public function addPriceTier(array $tier): static
    {
        $this->priceTiers ??= [];
        $this->priceTiers[] = $tier;

        return $this;
    }

    public function removePriceTier(int $index): static
    {
        if (isset($this->priceTiers[$index])) {
            array_splice($this->priceTiers, $index, 1);
        }

        return $this;
    }
}

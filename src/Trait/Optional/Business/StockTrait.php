<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use Doctrine\ORM\Mapping as ORM;

trait StockTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $stock = null;

    #[ORM\Column(nullable: true)]
    protected ?int $stockAlert = null;

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(?int $stock): static
    {
        $this->stock = $stock;

        return $this;
    }

    public function getStockAlert(): ?int
    {
        return $this->stockAlert;
    }

    public function setStockAlert(?int $stockAlert): static
    {
        $this->stockAlert = $stockAlert;

        return $this;
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function isLowStock(): bool
    {
        return $this->stockAlert !== null && $this->stock <= $this->stockAlert;
    }
}

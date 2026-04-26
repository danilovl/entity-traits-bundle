<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface StockAwareInterface
{
    public function getStock(): ?int;

    public function setStock(?int $stock): static;

    public function getStockAlert(): ?int;

    public function setStockAlert(?int $stockAlert): static;

    public function isInStock(): bool;

    public function isLowStock(): bool;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface BarcodeAwareInterface
{
    public function getBarcode(): ?string;

    public function setBarcode(?string $barcode): static;
}

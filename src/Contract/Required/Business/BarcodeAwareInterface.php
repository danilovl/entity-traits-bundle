<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Business;

interface BarcodeAwareInterface
{
    public function getBarcode(): string;

    public function setBarcode(string $barcode): static;
}

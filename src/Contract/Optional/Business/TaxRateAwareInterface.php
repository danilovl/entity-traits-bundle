<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface TaxRateAwareInterface
{
    public function getTaxRate(): ?float;

    public function setTaxRate(?float $taxRate): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Geographic;

interface CurrencyAwareInterface
{
    public function getCurrency(): string;

    public function setCurrency(string $currency): static;
}

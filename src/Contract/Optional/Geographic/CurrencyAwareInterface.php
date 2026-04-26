<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Geographic;

interface CurrencyAwareInterface
{
    public function getCurrency(): ?string;

    public function setCurrency(?string $currency): static;
}

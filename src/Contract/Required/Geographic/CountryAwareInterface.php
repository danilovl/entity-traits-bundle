<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Geographic;

interface CountryAwareInterface
{
    public function getCountry(): string;

    public function setCountry(string $country): static;
}

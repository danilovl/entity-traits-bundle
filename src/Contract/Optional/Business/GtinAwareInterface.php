<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface GtinAwareInterface
{
    public function getGtin(): ?string;

    public function setGtin(?string $gtin): static;
}

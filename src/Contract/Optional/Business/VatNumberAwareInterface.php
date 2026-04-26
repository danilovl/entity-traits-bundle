<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface VatNumberAwareInterface
{
    public function getVatNumber(): ?string;

    public function setVatNumber(?string $vatNumber): static;
}

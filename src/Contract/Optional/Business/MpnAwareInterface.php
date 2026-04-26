<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface MpnAwareInterface
{
    public function getMpn(): ?string;

    public function setMpn(?string $mpn): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface IpAddressAwareInterface
{
    public function getIpAddress(): ?string;

    public function setIpAddress(?string $ipAddress): static;
}

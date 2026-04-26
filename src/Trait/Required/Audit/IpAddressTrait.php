<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Audit;

use Doctrine\ORM\Mapping as ORM;

trait IpAddressTrait
{
    #[ORM\Column(length: 45, nullable: false)]
    protected string $ipAddress;

    public function getIpAddress(): string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(string $ipAddress): static
    {
        $this->ipAddress = $ipAddress;

        return $this;
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Audit;

use Doctrine\ORM\Mapping as ORM;

trait IpAddressTrait
{
    #[ORM\Column(length: 45, nullable: true)]
    protected ?string $ipAddress = null;

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(?string $ipAddress): static
    {
        $this->ipAddress = $ipAddress;

        return $this;
    }
}

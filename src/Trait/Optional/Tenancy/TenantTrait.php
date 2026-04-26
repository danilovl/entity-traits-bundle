<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Tenancy;

use Doctrine\ORM\Mapping as ORM;

trait TenantTrait
{
    #[ORM\Column(nullable: true)]
    protected ?int $tenantId = null;

    public function getTenantId(): ?int
    {
        return $this->tenantId;
    }

    public function setTenantId(?int $tenantId): static
    {
        $this->tenantId = $tenantId;

        return $this;
    }
}

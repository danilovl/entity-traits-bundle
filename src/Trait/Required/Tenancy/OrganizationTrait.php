<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Tenancy;

use Doctrine\ORM\Mapping as ORM;

trait OrganizationTrait
{
    #[ORM\Column(nullable: false)]
    protected int $organizationId;

    public function getOrganizationId(): int
    {
        return $this->organizationId;
    }

    public function setOrganizationId(int $organizationId): static
    {
        $this->organizationId = $organizationId;

        return $this;
    }
}

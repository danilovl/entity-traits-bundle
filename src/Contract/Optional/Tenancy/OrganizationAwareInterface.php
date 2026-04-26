<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Tenancy;

interface OrganizationAwareInterface
{
    public function getOrganizationId(): ?int;

    public function setOrganizationId(?int $organizationId): static;
}

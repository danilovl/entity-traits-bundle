<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Tenancy;

interface TenantAwareInterface
{
    public function getTenantId(): int;

    public function setTenantId(int $tenantId): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Tenancy;

interface WorkspaceAwareInterface
{
    public function getWorkspaceId(): ?int;

    public function setWorkspaceId(?int $workspaceId): static;
}

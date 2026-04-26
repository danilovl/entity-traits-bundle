<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Tenancy;

use Doctrine\ORM\Mapping as ORM;

trait WorkspaceTrait
{
    #[ORM\Column(nullable: false)]
    protected int $workspaceId;

    public function getWorkspaceId(): int
    {
        return $this->workspaceId;
    }

    public function setWorkspaceId(int $workspaceId): static
    {
        $this->workspaceId = $workspaceId;

        return $this;
    }
}

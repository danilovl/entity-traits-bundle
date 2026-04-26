<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Tenancy;

use Doctrine\ORM\Mapping as ORM;

trait WorkspaceTrait
{
    #[ORM\Column(nullable: true)]
    protected ?int $workspaceId = null;

    public function getWorkspaceId(): ?int
    {
        return $this->workspaceId;
    }

    public function setWorkspaceId(?int $workspaceId): static
    {
        $this->workspaceId = $workspaceId;

        return $this;
    }
}

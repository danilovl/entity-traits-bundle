<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Tenancy;

use Doctrine\ORM\Mapping as ORM;

trait TeamTrait
{
    #[ORM\Column(nullable: true)]
    protected ?int $teamId = null;

    public function getTeamId(): ?int
    {
        return $this->teamId;
    }

    public function setTeamId(?int $teamId): static
    {
        $this->teamId = $teamId;

        return $this;
    }
}

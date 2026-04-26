<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Tenancy;

use Doctrine\ORM\Mapping as ORM;

trait TeamTrait
{
    #[ORM\Column(nullable: false)]
    protected int $teamId;

    public function getTeamId(): int
    {
        return $this->teamId;
    }

    public function setTeamId(int $teamId): static
    {
        $this->teamId = $teamId;

        return $this;
    }
}

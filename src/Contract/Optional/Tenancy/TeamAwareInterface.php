<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Tenancy;

interface TeamAwareInterface
{
    public function getTeamId(): ?int;

    public function setTeamId(?int $teamId): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface OwnerAwareInterface
{
    public function getOwner(): ?object;

    public function setOwner(?object $owner): static;
}

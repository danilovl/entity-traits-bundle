<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface ApprovedAwareInterface
{
    public function isApproved(): ?bool;

    public function setApproved(?bool $approved): static;
}

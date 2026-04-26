<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface PinnedAwareInterface
{
    public function isPinned(): ?bool;

    public function setPinned(?bool $pinned): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface VisibleAwareInterface
{
    public function isVisible(): ?bool;

    public function setVisible(?bool $visible): static;
}

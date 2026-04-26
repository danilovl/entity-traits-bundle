<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Status;

interface VisibleAwareInterface
{
    public function isVisible(): bool;

    public function setVisible(bool $visible): static;
}

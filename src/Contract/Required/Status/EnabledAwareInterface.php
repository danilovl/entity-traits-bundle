<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Status;

interface EnabledAwareInterface
{
    public function isEnabled(): bool;

    public function setEnabled(bool $enabled): static;
}

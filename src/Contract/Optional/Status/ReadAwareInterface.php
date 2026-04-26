<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface ReadAwareInterface
{
    public function isRead(): ?bool;

    public function setRead(?bool $read): static;
}

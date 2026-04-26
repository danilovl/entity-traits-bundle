<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Status;

interface PublicAwareInterface
{
    public function isPublic(): bool;

    public function setPublic(bool $public): static;
}

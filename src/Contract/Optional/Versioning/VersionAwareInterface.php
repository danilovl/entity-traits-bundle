<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Versioning;

interface VersionAwareInterface
{
    public function getVersion(): ?int;

    public function setVersion(?int $version): static;
}

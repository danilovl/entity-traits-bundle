<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Integration;

interface ExternalSourceAwareInterface
{
    public function getExternalSource(): string;

    public function setExternalSource(string $externalSource): static;
}

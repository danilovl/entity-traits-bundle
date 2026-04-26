<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Integration;

interface ExternalSourceAwareInterface
{
    public function getExternalSource(): ?string;

    public function setExternalSource(?string $externalSource): static;
}

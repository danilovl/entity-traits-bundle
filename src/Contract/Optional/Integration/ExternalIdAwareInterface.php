<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Integration;

interface ExternalIdAwareInterface
{
    public function getExternalId(): ?string;

    public function setExternalId(?string $externalId): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Integration;

interface ExternalUrlAwareInterface
{
    public function getExternalUrl(): ?string;

    public function setExternalUrl(?string $externalUrl): static;
}

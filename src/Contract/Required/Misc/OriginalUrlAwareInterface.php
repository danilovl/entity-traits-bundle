<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface OriginalUrlAwareInterface
{
    public function getOriginalUrl(): string;

    public function setOriginalUrl(string $originalUrl): static;
}

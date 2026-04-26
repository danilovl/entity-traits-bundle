<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Seo;

interface CanonicalUrlAwareInterface
{
    public function getCanonicalUrl(): string;

    public function setCanonicalUrl(string $canonicalUrl): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface SitemapAwareInterface
{
    public function getSitemapPriority(): ?float;

    public function setSitemapPriority(?float $sitemapPriority): static;

    public function getSitemapChangefreq(): ?string;

    public function setSitemapChangefreq(?string $sitemapChangefreq): static;
}

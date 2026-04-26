<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Seo;

use Doctrine\ORM\Mapping as ORM;

trait SitemapTrait
{
    #[ORM\Column(nullable: false)]
    protected float $sitemapPriority;

    #[ORM\Column(length: 10, nullable: false)]
    protected string $sitemapChangefreq;

    public function getSitemapPriority(): float
    {
        return $this->sitemapPriority;
    }

    public function setSitemapPriority(float $sitemapPriority): static
    {
        $this->sitemapPriority = $sitemapPriority;

        return $this;
    }

    public function getSitemapChangefreq(): string
    {
        return $this->sitemapChangefreq;
    }

    public function setSitemapChangefreq(string $sitemapChangefreq): static
    {
        $this->sitemapChangefreq = $sitemapChangefreq;

        return $this;
    }
}

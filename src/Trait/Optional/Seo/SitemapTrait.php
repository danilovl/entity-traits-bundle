<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Seo;

use Doctrine\ORM\Mapping as ORM;

trait SitemapTrait
{
    #[ORM\Column(nullable: true)]
    protected ?float $sitemapPriority = null;

    #[ORM\Column(length: 10, nullable: true)]
    protected ?string $sitemapChangefreq = null;

    public function getSitemapPriority(): ?float
    {
        return $this->sitemapPriority;
    }

    public function setSitemapPriority(?float $sitemapPriority): static
    {
        $this->sitemapPriority = $sitemapPriority;

        return $this;
    }

    public function getSitemapChangefreq(): ?string
    {
        return $this->sitemapChangefreq;
    }

    public function setSitemapChangefreq(?string $sitemapChangefreq): static
    {
        $this->sitemapChangefreq = $sitemapChangefreq;

        return $this;
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Seo;

use Doctrine\ORM\Mapping as ORM;

trait CanonicalUrlTrait
{
    #[ORM\Column(length: 500, nullable: false)]
    protected string $canonicalUrl;

    public function getCanonicalUrl(): string
    {
        return $this->canonicalUrl;
    }

    public function setCanonicalUrl(string $canonicalUrl): static
    {
        $this->canonicalUrl = $canonicalUrl;

        return $this;
    }
}

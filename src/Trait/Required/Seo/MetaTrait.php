<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Seo;

use Doctrine\ORM\Mapping as ORM;

trait MetaTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $metaTitle;

    #[ORM\Column(length: 500, nullable: false)]
    protected string $metaDescription;

    #[ORM\Column(length: 500, nullable: false)]
    protected string $metaKeywords;

    public function getMetaTitle(): string
    {
        return $this->metaTitle;
    }

    public function setMetaTitle(string $metaTitle): static
    {
        $this->metaTitle = $metaTitle;

        return $this;
    }

    public function getMetaDescription(): string
    {
        return $this->metaDescription;
    }

    public function setMetaDescription(string $metaDescription): static
    {
        $this->metaDescription = $metaDescription;

        return $this;
    }

    public function getMetaKeywords(): string
    {
        return $this->metaKeywords;
    }

    public function setMetaKeywords(string $metaKeywords): static
    {
        $this->metaKeywords = $metaKeywords;

        return $this;
    }
}

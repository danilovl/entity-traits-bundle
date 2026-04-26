<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Seo;

use Doctrine\ORM\Mapping as ORM;

trait OgMetaTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $ogTitle;

    #[ORM\Column(length: 500, nullable: false)]
    protected string $ogDescription;

    #[ORM\Column(length: 500, nullable: false)]
    protected string $ogImage;

    public function getOgTitle(): string
    {
        return $this->ogTitle;
    }

    public function setOgTitle(string $ogTitle): static
    {
        $this->ogTitle = $ogTitle;

        return $this;
    }

    public function getOgDescription(): string
    {
        return $this->ogDescription;
    }

    public function setOgDescription(string $ogDescription): static
    {
        $this->ogDescription = $ogDescription;

        return $this;
    }

    public function getOgImage(): string
    {
        return $this->ogImage;
    }

    public function setOgImage(string $ogImage): static
    {
        $this->ogImage = $ogImage;

        return $this;
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Seo;

use Doctrine\ORM\Mapping as ORM;

trait OgMetaTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $ogTitle = null;

    #[ORM\Column(length: 500, nullable: true)]
    protected ?string $ogDescription = null;

    #[ORM\Column(length: 500, nullable: true)]
    protected ?string $ogImage = null;

    public function getOgTitle(): ?string
    {
        return $this->ogTitle;
    }

    public function setOgTitle(?string $ogTitle): static
    {
        $this->ogTitle = $ogTitle;

        return $this;
    }

    public function getOgDescription(): ?string
    {
        return $this->ogDescription;
    }

    public function setOgDescription(?string $ogDescription): static
    {
        $this->ogDescription = $ogDescription;

        return $this;
    }

    public function getOgImage(): ?string
    {
        return $this->ogImage;
    }

    public function setOgImage(?string $ogImage): static
    {
        $this->ogImage = $ogImage;

        return $this;
    }
}

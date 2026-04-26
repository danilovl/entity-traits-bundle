<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Seo;

use Doctrine\ORM\Mapping as ORM;

trait TwitterCardTrait
{
    #[ORM\Column(length: 30, nullable: true)]
    protected ?string $twitterCard = null;

    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $twitterTitle = null;

    #[ORM\Column(length: 500, nullable: true)]
    protected ?string $twitterDescription = null;

    #[ORM\Column(length: 2_048, nullable: true)]
    protected ?string $twitterImage = null;

    public function getTwitterCard(): ?string
    {
        return $this->twitterCard;
    }

    public function setTwitterCard(?string $twitterCard): static
    {
        $this->twitterCard = $twitterCard;

        return $this;
    }

    public function getTwitterTitle(): ?string
    {
        return $this->twitterTitle;
    }

    public function setTwitterTitle(?string $twitterTitle): static
    {
        $this->twitterTitle = $twitterTitle;

        return $this;
    }

    public function getTwitterDescription(): ?string
    {
        return $this->twitterDescription;
    }

    public function setTwitterDescription(?string $twitterDescription): static
    {
        $this->twitterDescription = $twitterDescription;

        return $this;
    }

    public function getTwitterImage(): ?string
    {
        return $this->twitterImage;
    }

    public function setTwitterImage(?string $twitterImage): static
    {
        $this->twitterImage = $twitterImage;

        return $this;
    }
}

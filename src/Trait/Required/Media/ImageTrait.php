<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Media;

use Doctrine\ORM\Mapping as ORM;

trait ImageTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $image;

    #[ORM\Column(length: 255, nullable: false)]
    protected string $imageAlt;

    public function getImage(): string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getImageAlt(): string
    {
        return $this->imageAlt;
    }

    public function setImageAlt(string $imageAlt): static
    {
        $this->imageAlt = $imageAlt;

        return $this;
    }
}

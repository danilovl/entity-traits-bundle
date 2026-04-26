<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Media;

use Doctrine\ORM\Mapping as ORM;

trait ThumbnailTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $thumbnail;

    public function getThumbnail(): string
    {
        return $this->thumbnail;
    }

    public function setThumbnail(string $thumbnail): static
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }
}

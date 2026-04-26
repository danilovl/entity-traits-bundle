<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Content;

use Doctrine\ORM\Mapping as ORM;

trait SubtitleTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $subtitle;

    public function getSubtitle(): string
    {
        return $this->subtitle;
    }

    public function setSubtitle(string $subtitle): static
    {
        $this->subtitle = $subtitle;

        return $this;
    }
}

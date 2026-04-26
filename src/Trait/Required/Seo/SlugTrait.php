<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Seo;

use Doctrine\ORM\Mapping as ORM;

trait SlugTrait
{
    #[ORM\Column(length: 255, unique: true, nullable: false)]
    protected string $slug;

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }
}

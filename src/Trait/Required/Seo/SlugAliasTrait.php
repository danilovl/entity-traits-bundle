<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Seo;

use Doctrine\ORM\Mapping as ORM;

trait SlugAliasTrait
{
    #[ORM\Column(length: 255, nullable: false, unique: true)]
    protected string $slugAlias;

    public function getSlugAlias(): string
    {
        return $this->slugAlias;
    }

    public function setSlugAlias(string $slugAlias): static
    {
        $this->slugAlias = $slugAlias;

        return $this;
    }
}

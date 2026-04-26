<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Seo;

use Doctrine\ORM\Mapping as ORM;

trait SlugAliasTrait
{
    #[ORM\Column(length: 255, nullable: true, unique: true)]
    protected ?string $slugAlias = null;

    public function getSlugAlias(): ?string
    {
        return $this->slugAlias;
    }

    public function setSlugAlias(?string $slugAlias): static
    {
        $this->slugAlias = $slugAlias;

        return $this;
    }
}

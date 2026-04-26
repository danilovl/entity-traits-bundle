<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface SlugAliasAwareInterface
{
    public function getSlugAlias(): ?string;

    public function setSlugAlias(?string $slugAlias): static;
}

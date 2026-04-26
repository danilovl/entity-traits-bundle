<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface SlugAwareInterface
{
    public function getSlug(): ?string;

    public function setSlug(?string $slug): static;
}

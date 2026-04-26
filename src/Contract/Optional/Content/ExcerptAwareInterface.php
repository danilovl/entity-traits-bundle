<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface ExcerptAwareInterface
{
    public function getExcerpt(): ?string;

    public function setExcerpt(?string $excerpt): static;
}

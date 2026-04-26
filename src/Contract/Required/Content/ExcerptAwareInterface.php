<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Content;

interface ExcerptAwareInterface
{
    public function getExcerpt(): string;

    public function setExcerpt(string $excerpt): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface ContentAwareInterface
{
    public function getContent(): ?string;

    public function setContent(?string $content): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface SubtitleAwareInterface
{
    public function getSubtitle(): ?string;

    public function setSubtitle(?string $subtitle): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Media;

interface AltTextAwareInterface
{
    public function getAltText(): ?string;

    public function setAltText(?string $altText): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Media;

interface CaptionAwareInterface
{
    public function getCaption(): ?string;

    public function setCaption(?string $caption): static;
}

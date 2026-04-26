<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Media;

interface AudioAwareInterface
{
    public function getAudio(): ?string;

    public function setAudio(?string $audio): static;
}

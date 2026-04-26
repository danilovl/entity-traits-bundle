<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Media;

interface ThumbnailAwareInterface
{
    public function getThumbnail(): string;

    public function setThumbnail(string $thumbnail): static;
}

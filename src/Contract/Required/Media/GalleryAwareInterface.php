<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Media;

interface GalleryAwareInterface
{
    /**
     * @return array<int, string>
     */
    public function getGallery(): array;

    /**
     * @param array<int, string> $gallery
     */
    public function setGallery(array $gallery): static;

    public function addImage(string $image): static;

    public function removeImage(string $image): static;
}

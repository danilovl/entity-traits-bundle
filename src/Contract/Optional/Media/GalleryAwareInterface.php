<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Media;

interface GalleryAwareInterface
{
    /**
     * @return array<int, string>|null
     */
    public function getGallery(): ?array;

    /**
     * @param array<int, string>|null $gallery
     */
    public function setGallery(?array $gallery): static;

    public function addImage(string $image): static;

    public function removeImage(string $image): static;
}

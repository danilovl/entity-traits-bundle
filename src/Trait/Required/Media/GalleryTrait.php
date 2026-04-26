<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Media;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait GalleryTrait
{
    /**
     * @var array<int, string>
     */
    #[ORM\Column(type: Types::JSON, nullable: false)]
    protected array $gallery = [];

    /**
     * @return array<int, string>
     */
    public function getGallery(): array
    {
        return $this->gallery;
    }

    /**
     * @param array<int, string> $gallery
     */
    public function setGallery(array $gallery): static
    {
        $this->gallery = $gallery;

        return $this;
    }

    public function addImage(string $image): static
    {
        if (!in_array($image, $this->gallery, true)) {
            $this->gallery[] = $image;
        }

        return $this;
    }

    public function removeImage(string $image): static
    {
        $this->gallery = array_values(
            array_filter($this->gallery, static fn (string $item): bool => $item !== $image)
        );

        return $this;
    }
}

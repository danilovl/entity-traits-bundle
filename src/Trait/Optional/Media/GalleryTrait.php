<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Media;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait GalleryTrait
{
    /**
     * @var array<int, string>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $gallery = null;

    /**
     * @return array<int, string>|null
     */
    public function getGallery(): ?array
    {
        return $this->gallery;
    }

    /**
     * @param array<int, string>|null $gallery
     */
    public function setGallery(?array $gallery): static
    {
        $this->gallery = $gallery;

        return $this;
    }

    public function addImage(string $image): static
    {
        if ($this->gallery === null) {
            $this->gallery = [];
        }

        if (!in_array($image, $this->gallery, true)) {
            $this->gallery[] = $image;
        }

        return $this;
    }

    public function removeImage(string $image): static
    {
        if ($this->gallery === null) {
            return $this;
        }

        $this->gallery = array_values(
            array_filter($this->gallery, static fn (string $item): bool => $item !== $image)
        );

        return $this;
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait FeaturedTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $featured = null;

    public function isFeatured(): ?bool
    {
        return $this->featured;
    }

    public function setFeatured(?bool $featured): static
    {
        $this->featured = $featured;

        return $this;
    }

    public function toggleFeatured(): static
    {
        $this->featured = !($this->featured ?? false);

        return $this;
    }
}

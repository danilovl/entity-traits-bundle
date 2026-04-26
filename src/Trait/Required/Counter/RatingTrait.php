<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait RatingTrait
{
    #[ORM\Column(nullable: false)]
    protected float $rating;

    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $ratingCount = 0;

    public function getRating(): float
    {
        return $this->rating;
    }

    public function setRating(float $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function getRatingCount(): int
    {
        return $this->ratingCount;
    }

    public function setRatingCount(int $ratingCount): static
    {
        $this->ratingCount = $ratingCount;

        return $this;
    }

    public function getAverageRating(): ?float
    {
        return $this->ratingCount > 0 ? $this->rating : null;
    }
}

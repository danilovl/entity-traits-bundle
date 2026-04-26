<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface RatingAwareInterface
{
    public function getRating(): ?float;

    public function setRating(?float $rating): static;

    public function getRatingCount(): ?int;

    public function setRatingCount(?int $ratingCount): static;

    public function getAverageRating(): ?float;
}

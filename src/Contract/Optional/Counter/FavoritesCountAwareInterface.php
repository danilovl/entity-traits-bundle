<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface FavoritesCountAwareInterface
{
    public function getFavoritesCount(): ?int;

    public function setFavoritesCount(?int $favoritesCount): static;

    public function incrementFavoritesCount(int $by = 1): static;

    public function decrementFavoritesCount(int $by = 1): static;
}

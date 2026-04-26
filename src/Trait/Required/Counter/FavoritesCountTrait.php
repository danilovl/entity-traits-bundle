<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait FavoritesCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $favoritesCount = 0;

    public function getFavoritesCount(): int
    {
        return $this->favoritesCount;
    }

    public function setFavoritesCount(int $favoritesCount): static
    {
        $this->favoritesCount = $favoritesCount;

        return $this;
    }

    public function incrementFavoritesCount(int $by = 1): static
    {
        $this->favoritesCount += $by;

        return $this;
    }

    public function decrementFavoritesCount(int $by = 1): static
    {
        $this->favoritesCount -= $by;

        return $this;
    }
}

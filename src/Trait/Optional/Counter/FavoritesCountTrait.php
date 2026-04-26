<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait FavoritesCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $favoritesCount = null;

    public function getFavoritesCount(): ?int
    {
        return $this->favoritesCount;
    }

    public function setFavoritesCount(?int $favoritesCount): static
    {
        $this->favoritesCount = $favoritesCount;

        return $this;
    }

    public function incrementFavoritesCount(int $by = 1): static
    {
        $this->favoritesCount = ($this->favoritesCount ?? 0) + $by;

        return $this;
    }

    public function decrementFavoritesCount(int $by = 1): static
    {
        $this->favoritesCount = ($this->favoritesCount ?? 0) - $by;

        return $this;
    }
}

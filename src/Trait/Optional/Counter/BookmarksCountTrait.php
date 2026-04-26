<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait BookmarksCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $bookmarksCount = null;

    public function getBookmarksCount(): ?int
    {
        return $this->bookmarksCount;
    }

    public function setBookmarksCount(?int $bookmarksCount): static
    {
        $this->bookmarksCount = $bookmarksCount;

        return $this;
    }

    public function incrementBookmarksCount(int $by = 1): static
    {
        $this->bookmarksCount = ($this->bookmarksCount ?? 0) + $by;

        return $this;
    }

    public function decrementBookmarksCount(int $by = 1): static
    {
        $this->bookmarksCount = ($this->bookmarksCount ?? 0) - $by;

        return $this;
    }
}

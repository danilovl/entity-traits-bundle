<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait BookmarksCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $bookmarksCount = 0;

    public function getBookmarksCount(): int
    {
        return $this->bookmarksCount;
    }

    public function setBookmarksCount(int $bookmarksCount): static
    {
        $this->bookmarksCount = $bookmarksCount;

        return $this;
    }

    public function incrementBookmarksCount(int $by = 1): static
    {
        $this->bookmarksCount += $by;

        return $this;
    }

    public function decrementBookmarksCount(int $by = 1): static
    {
        $this->bookmarksCount -= $by;

        return $this;
    }
}

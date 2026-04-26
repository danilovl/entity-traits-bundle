<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface BookmarksCountAwareInterface
{
    public function getBookmarksCount(): ?int;

    public function setBookmarksCount(?int $bookmarksCount): static;

    public function incrementBookmarksCount(int $by = 1): static;

    public function decrementBookmarksCount(int $by = 1): static;
}

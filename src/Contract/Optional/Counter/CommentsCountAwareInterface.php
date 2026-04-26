<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface CommentsCountAwareInterface
{
    public function getCommentsCount(): ?int;

    public function setCommentsCount(?int $commentsCount): static;

    public function incrementCommentsCount(int $by = 1): static;

    public function decrementCommentsCount(int $by = 1): static;
}

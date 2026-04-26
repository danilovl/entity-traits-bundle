<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface LikesCountAwareInterface
{
    public function getLikesCount(): ?int;

    public function setLikesCount(?int $likesCount): static;

    public function incrementLikesCount(int $by = 1): static;

    public function decrementLikesCount(int $by = 1): static;
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface FollowingCountAwareInterface
{
    public function getFollowingCount(): ?int;

    public function setFollowingCount(?int $followingCount): static;

    public function incrementFollowingCount(int $by = 1): static;

    public function decrementFollowingCount(int $by = 1): static;
}

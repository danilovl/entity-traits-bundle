<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface FollowersCountAwareInterface
{
    public function getFollowersCount(): ?int;

    public function setFollowersCount(?int $followersCount): static;

    public function incrementFollowersCount(int $by = 1): static;

    public function decrementFollowersCount(int $by = 1): static;
}

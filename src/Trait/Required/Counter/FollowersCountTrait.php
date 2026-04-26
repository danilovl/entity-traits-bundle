<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait FollowersCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $followersCount = 0;

    public function getFollowersCount(): int
    {
        return $this->followersCount;
    }

    public function setFollowersCount(int $followersCount): static
    {
        $this->followersCount = $followersCount;

        return $this;
    }

    public function incrementFollowersCount(int $by = 1): static
    {
        $this->followersCount += $by;

        return $this;
    }

    public function decrementFollowersCount(int $by = 1): static
    {
        $this->followersCount -= $by;

        return $this;
    }
}

<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait FollowingCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $followingCount = 0;

    public function getFollowingCount(): int
    {
        return $this->followingCount;
    }

    public function setFollowingCount(int $followingCount): static
    {
        $this->followingCount = $followingCount;

        return $this;
    }

    public function incrementFollowingCount(int $by = 1): static
    {
        $this->followingCount += $by;

        return $this;
    }

    public function decrementFollowingCount(int $by = 1): static
    {
        $this->followingCount -= $by;

        return $this;
    }
}
